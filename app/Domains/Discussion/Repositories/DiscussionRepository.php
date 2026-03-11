<?php

namespace App\Domains\Discussion\Repositories;

use App\Domains\Discussion\Models\Discussion;
use App\Domains\Discussion\Models\DiscussionReply;
use App\Domains\Discussion\Models\DiscussionVote;
use App\Domains\Discussion\Repositories\Contracts\DiscussionRepositoryInterface;
use App\Domains\Course\Models\Course;
use App\Domains\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DiscussionRepository implements DiscussionRepositoryInterface
{
    // ==================== DISCUSSION METHODS ====================

    public function findById(int $id): ?Discussion
    {
        return Cache::remember('discussion.' . $id, 3600, function () use ($id) {
            return Discussion::with(['user', 'course', 'lesson', 'user.roles'])
                ->withCount('replies')
                ->find($id);
        });
    }

    public function getByCourse(int $courseId, array $filters = []): LengthAwarePaginator
    {
        $query = Discussion::with(['user', 'user.roles'])
            ->withCount('replies')
            ->where('course_id', $courseId);

        // Filter by type
        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        // Filter by pinned
        if (isset($filters['pinned']) && $filters['pinned']) {
            $query->where('is_pinned', true);
        }

        // Filter by user
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Filter by lesson
        if (isset($filters['lesson_id'])) {
            $query->where('lesson_id', $filters['lesson_id']);
        }

        // Filter by tags
        if (isset($filters['tag'])) {
            $query->whereJsonContains('tags', $filters['tag']);
        }

        // Sorting
        switch ($filters['sort'] ?? 'recent') {
            case 'popular':
                $query->orderBy('views_count', 'desc')
                    ->orderBy('replies_count', 'desc');
                break;
            case 'unanswered':
                $query->where('replies_count', 0)
                    ->orderBy('created_at', 'desc');
                break;
            case 'pinned':
                $query->orderBy('is_pinned', 'desc')
                    ->orderBy('last_reply_at', 'desc');
                break;
            case 'recent':
            default:
                $query->orderBy('is_pinned', 'desc')
                    ->orderBy('last_reply_at', 'desc')
                    ->orderBy('created_at', 'desc');
                break;
        }

        $perPage = $filters['per_page'] ?? 15;

        return $query->paginate($perPage);
    }

    public function getByLesson(int $lessonId, array $filters = []): LengthAwarePaginator
    {
        $filters['lesson_id'] = $lessonId;
        return $this->getByCourse(0, $filters); // Course ID will be ignored because lesson_id is set
    }

    public function getUserDiscussions(int $userId): LengthAwarePaginator
    {
        return Discussion::with(['course', 'lesson'])
            ->withCount('replies')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function search(string $keyword, array $filters = []): LengthAwarePaginator
    {
        $query = Discussion::with(['user', 'course', 'lesson'])
            ->withCount('replies')
            ->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%")
                    ->orWhereJsonContains('tags', $keyword);
            });

        if (isset($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $perPage = $filters['per_page'] ?? 15;

        return $query->orderBy('relevance', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): Discussion
    {
        DB::beginTransaction();

        try {
            // Set initial values
            $data['views_count'] = 0;
            $data['replies_count'] = 0;
            $data['likes_count'] = 0;
            $data['last_reply_at'] = null;

            $discussion = Discussion::create($data);

            // Log activity
            activity()
                ->performedOn($discussion)
                ->causedBy($discussion->user)
                ->withProperties([
                    'course_id' => $discussion->course_id,
                    'title' => $discussion->title,
                ])
                ->log('created_discussion');

            DB::commit();
            $this->clearCache($discussion->id);

            return $discussion;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Discussion creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(Discussion $discussion, array $data): bool
    {
        $updated = $discussion->update($data);

        if ($updated) {
            $this->clearCache($discussion->id);

            // Log activity
            activity()
                ->performedOn($discussion)
                ->causedBy($discussion->user)
                ->log('updated_discussion');
        }

        return $updated;
    }

    public function delete(Discussion $discussion): bool
    {
        DB::beginTransaction();

        try {
            // Delete all replies and votes first
            $discussion->replies()->delete();
            $discussion->votes()->delete();

            $deleted = $discussion->delete();

            DB::commit();
            $this->clearCache($discussion->id);

            // Log activity
            activity()
                ->performedOn($discussion)
                ->causedBy($discussion->user)
                ->log('deleted_discussion');

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function pin(Discussion $discussion): bool
    {
        $updated = $discussion->update(['is_pinned' => true]);

        if ($updated) {
            $this->clearCache($discussion->id);
        }

        return $updated;
    }

    public function unpin(Discussion $discussion): bool
    {
        $updated = $discussion->update(['is_pinned' => false]);

        if ($updated) {
            $this->clearCache($discussion->id);
        }

        return $updated;
    }

    public function lock(Discussion $discussion): bool
    {
        $updated = $discussion->update(['is_locked' => true]);

        if ($updated) {
            $this->clearCache($discussion->id);
        }

        return $updated;
    }

    public function unlock(Discussion $discussion): bool
    {
        $updated = $discussion->update(['is_locked' => false]);

        if ($updated) {
            $this->clearCache($discussion->id);
        }

        return $updated;
    }

    public function incrementViews(Discussion $discussion): void
    {
        $discussion->incrementViews();
        $this->clearCache($discussion->id);
    }

    public function toggleVote(Discussion $discussion, int $userId): bool
    {
        $result = $discussion->toggleVote($userId);
        $this->clearCache($discussion->id);

        return $result;
    }

    // ==================== REPLY METHODS ====================

    public function getReplies(Discussion $discussion, array $filters = []): LengthAwarePaginator
    {
        $query = $discussion->replies()
            ->with(['user', 'user.roles']);

        // Filter by solution
        if (isset($filters['solutions']) && $filters['solutions']) {
            $query->where('is_solution', true);
        }

        // Filter by user
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Sorting
        switch ($filters['sort'] ?? 'oldest') {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $query->orderBy('likes_count', 'desc');
                break;
            case 'oldest':
            default:
                $query->orderBy('created_at', 'asc');
                break;
        }

        $perPage = $filters['per_page'] ?? 20;

        return $query->paginate($perPage);
    }

    public function addReply(Discussion $discussion, array $data): DiscussionReply
    {
        DB::beginTransaction();

        try {
            // Create reply
            $data['likes_count'] = 0;
            $reply = $discussion->replies()->create($data);

            // Update discussion stats
            $discussion->increment('replies_count');
            $discussion->update(['last_reply_at' => now()]);

            // Send notifications to mentioned users
            if (!empty($data['mentions'])) {
                $this->notifyMentionedUsers($reply, $data['mentions']);
            }

            DB::commit();
            $this->clearCache($discussion->id);

            // Log activity
            activity()
                ->performedOn($discussion)
                ->causedBy($reply->user)
                ->withProperties([
                    'reply_id' => $reply->id,
                    'discussion_title' => $discussion->title,
                ])
                ->log('replied_to_discussion');

            return $reply;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Reply creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateReply(DiscussionReply $reply, array $data): bool
    {
        $data['is_edited'] = true;
        $data['edited_at'] = now();

        $updated = $reply->update($data);

        if ($updated) {
            $this->clearCache($reply->discussion_id);
        }

        return $updated;
    }

    public function deleteReply(DiscussionReply $reply): bool
    {
        DB::beginTransaction();

        try {
            $discussionId = $reply->discussion_id;

            // Delete votes first
            $reply->votes()->delete();

            $deleted = $reply->delete();

            if ($deleted) {
                // Update discussion stats
                $discussion = Discussion::find($discussionId);
                $discussion->decrement('replies_count');

                // Update last reply
                $lastReply = $discussion->replies()->latest()->first();
                $discussion->update(['last_reply_at' => $lastReply?->created_at]);
            }

            DB::commit();
            $this->clearCache($discussionId);

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function markAsSolution(DiscussionReply $reply): bool
    {
        DB::beginTransaction();

        try {
            $reply->markAsSolution();

            // Log activity
            activity()
                ->performedOn($reply->discussion)
                ->causedBy($reply->user)
                ->withProperties([
                    'reply_id' => $reply->id,
                ])
                ->log('marked_as_solution');

            DB::commit();
            $this->clearCache($reply->discussion_id);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function toggleReplyVote(DiscussionReply $reply, int $userId): bool
    {
        $result = $reply->toggleVote($userId);
        $this->clearCache($reply->discussion_id);

        return $result;
    }

    // ==================== STATS METHODS ====================

    public function getStats(int $courseId): array
    {
        return Cache::remember('discussion.stats.course.' . $courseId, 1800, function () use ($courseId) {
            $total = Discussion::where('course_id', $courseId)->count();
            $questions = Discussion::where('course_id', $courseId)
                ->where('type', 'question')
                ->count();
            $answered = Discussion::where('course_id', $courseId)
                ->where('type', 'question')
                ->whereHas('replies')
                ->count();
            $solved = Discussion::where('course_id', $courseId)
                ->whereHas('replies', function ($q) {
                    $q->where('is_solution', true);
                })
                ->count();

            $topContributors = Discussion::where('course_id', $courseId)
                ->select('user_id')
                ->selectRaw('count(*) as discussion_count')
                ->selectRaw('(SELECT count(*) FROM discussion_replies WHERE user_id = users.id) as reply_count')
                ->groupBy('user_id')
                ->with('user')
                ->orderBy('discussion_count', 'desc')
                ->limit(5)
                ->get()
                ->map(fn($item) => [
                    'user' => [
                        'id' => $item->user->id,
                        'name' => $item->user->name,
                        'avatar' => $item->user->avatar_url,
                    ],
                    'discussions' => $item->discussion_count,
                    'replies' => $item->reply_count ?? 0,
                ]);

            return [
                'total' => $total,
                'questions' => $questions,
                'answered' => $answered,
                'solved' => $solved,
                'answer_rate' => $questions > 0 ? round(($answered / $questions) * 100, 2) : 0,
                'solution_rate' => $questions > 0 ? round(($solved / $questions) * 100, 2) : 0,
                'top_contributors' => $topContributors,
            ];
        });
    }

    public function getUserStats(int $userId): array
    {
        return Cache::remember('discussion.stats.user.' . $userId, 1800, function () use ($userId) {
            $discussions = Discussion::where('user_id', $userId)->count();
            $replies = DiscussionReply::where('user_id', $userId)->count();
            $solutions = DiscussionReply::where('user_id', $userId)
                ->where('is_solution', true)
                ->count();
            $votes = DiscussionVote::where('user_id', $userId)->count();

            $popularDiscussions = Discussion::where('user_id', $userId)
                ->orderBy('views_count', 'desc')
                ->limit(3)
                ->get(['id', 'title', 'views_count', 'replies_count']);

            return [
                'discussions' => $discussions,
                'replies' => $replies,
                'solutions' => $solutions,
                'votes' => $votes,
                'helpfulness_score' => $replies > 0 ? round(($solutions / $replies) * 100, 2) : 0,
                'popular_discussions' => $popularDiscussions,
            ];
        });
    }

    // ==================== PRIVATE METHODS ====================

    private function notifyMentionedUsers(DiscussionReply $reply, array $userIds): void
    {
        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $user) {
            $user->notify(new \App\Notifications\DiscussionMentioned($reply));
        }
    }

    private function clearCache(?int $discussionId = null): void
    {
        if ($discussionId) {
            Cache::forget('discussion.' . $discussionId);
        }

        // Clear stats cache
        Cache::forget('discussion.stats.*');
    }
}
