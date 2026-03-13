<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Repositories\Contracts\DiscussionRepositoryInterface;
use App\Domains\Discussion\Models\Discussion;
use App\Domains\Discussion\Models\DiscussionReply;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DiscussionRepository implements DiscussionRepositoryInterface
{
    public function findById(int $id): ?Discussion
    {
        return Cache::remember('discussion.' . $id, 3600, function () use ($id) {
            return Discussion::with(['user', 'course', 'lesson'])->find($id);
        });
    }

    public function getByCourse(int $courseId, array $filters = []): LengthAwarePaginator
    {
        $query = Discussion::with(['user'])
            ->where('course_id', $courseId);

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['lesson_id'])) {
            $query->where('lesson_id', $filters['lesson_id']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['pinned']) && $filters['pinned']) {
            $query->where('is_pinned', true);
        }

        if (isset($filters['unanswered']) && $filters['unanswered']) {
            $query->where('replies_count', 0);
        }

        if (isset($filters['tag'])) {
            $query->whereJsonContains('tags', $filters['tag']);
        }

        $sort = $filters['sort'] ?? 'latest';
        switch ($sort) {
            case 'popular':
                $query->orderBy('views_count', 'desc')
                    ->orderBy('replies_count', 'desc');
                break;
            case 'unanswered':
                $query->where('replies_count', 0)
                    ->orderBy('created_at', 'desc');
                break;
            case 'latest':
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
        return $this->getByCourse(0, array_merge($filters, ['lesson_id' => $lessonId]));
    }

    public function getUserDiscussions(int $userId): LengthAwarePaginator
    {
        return Discussion::with(['course'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function search(string $keyword, array $filters = []): LengthAwarePaginator
    {
        $query = Discussion::with(['user', 'course'])
            ->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('content', 'like', "%{$keyword}%")
                    ->orWhereJsonContains('tags', $keyword);
            });

        if (isset($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        $perPage = $filters['per_page'] ?? 15;
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data): Discussion
    {
        DB::beginTransaction();

        try {
            $discussion = Discussion::create($data);
            DB::commit();
            $this->clearCache($discussion->id);

            return $discussion;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Discussion $discussion, array $data): bool
    {
        $updated = $discussion->update($data);

        if ($updated) {
            $this->clearCache($discussion->id);
        }

        return $updated;
    }

    public function delete(Discussion $discussion): bool
    {
        DB::beginTransaction();

        try {
            $discussion->replies()->delete();
            $deleted = $discussion->delete();

            DB::commit();
            $this->clearCache($discussion->id);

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
        $discussion->increment('views_count');
        $this->clearCache($discussion->id);
    }

    public function addReply(Discussion $discussion, array $data): DiscussionReply
    {
        DB::beginTransaction();

        try {
            $reply = $discussion->replies()->create($data);

            $discussion->increment('replies_count');
            $discussion->update(['last_reply_at' => now()]);

            DB::commit();
            $this->clearCache($discussion->id);

            return $reply;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function markAsSolution(DiscussionReply $reply): bool
    {
        DB::beginTransaction();

        try {
            $reply->discussion->replies()
                ->where('is_solution', true)
                ->update(['is_solution' => false]);

            $updated = $reply->update(['is_solution' => true]);

            DB::commit();
            $this->clearCache($reply->discussion_id);

            return $updated;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getStats(int $courseId): array
    {
        return Cache::remember('discussion.stats.' . $courseId, 1800, function () use ($courseId) {
            $total = Discussion::where('course_id', $courseId)->count();
            $questions = Discussion::where('course_id', $courseId)
                ->where('type', 'question')
                ->count();
            $answered = Discussion::where('course_id', $courseId)
                ->where('type', 'question')
                ->where('replies_count', '>', 0)
                ->count();
            $solved = Discussion::where('course_id', $courseId)
                ->whereHas('replies', fn($q) => $q->where('is_solution', true))
                ->count();

            return [
                'total' => $total,
                'questions' => $questions,
                'answered' => $answered,
                'solved' => $solved,
                'answer_rate' => $questions > 0 ? round(($answered / $questions) * 100, 2) : 0,
                'solution_rate' => $questions > 0 ? round(($solved / $questions) * 100, 2) : 0,
            ];
        });
    }

    private function clearCache(?int $discussionId = null): void
    {
        if ($discussionId) {
            Cache::forget('discussion.' . $discussionId);
        }
        Cache::forget('discussion.stats.*');
    }
}
