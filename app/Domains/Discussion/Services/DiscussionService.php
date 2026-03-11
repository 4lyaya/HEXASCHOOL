<?php

namespace App\Domains\Discussion\Services;

use App\Domains\Discussion\Models\Discussion;
use App\Domains\Discussion\Models\DiscussionReply;
use App\Domains\Discussion\Repositories\Contracts\DiscussionRepositoryInterface;
use App\Domains\Course\Models\Course;
use App\Domains\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;

class DiscussionService
{
    public function __construct(
        private DiscussionRepositoryInterface $discussionRepository
    ) {}

    // ==================== DISCUSSION METHODS ====================

    /**
     * Get discussion by ID
     */
    public function getDiscussion(int $id): ?Discussion
    {
        $discussion = $this->discussionRepository->findById($id);

        if ($discussion) {
            // Increment view count
            $this->discussionRepository->incrementViews($discussion);
        }

        return $discussion;
    }

    /**
     * Get discussions for a course
     */
    public function getCourseDiscussions(int $courseId, array $filters = []): LengthAwarePaginator
    {
        return $this->discussionRepository->getByCourse($courseId, $filters);
    }

    /**
     * Get discussions for a lesson
     */
    public function getLessonDiscussions(int $lessonId, array $filters = []): LengthAwarePaginator
    {
        return $this->discussionRepository->getByLesson($lessonId, $filters);
    }

    /**
     * Get user discussions
     */
    public function getUserDiscussions(User $user): LengthAwarePaginator
    {
        return $this->discussionRepository->getUserDiscussions($user->id);
    }

    /**
     * Search discussions
     */
    public function searchDiscussions(string $keyword, array $filters = []): LengthAwarePaginator
    {
        return $this->discussionRepository->search($keyword, $filters);
    }

    /**
     * Create new discussion
     */
    public function createDiscussion(array $data, User $user): Discussion
    {
        // Validate course access
        $course = Course::findOrFail($data['course_id']);

        if (!$course->isUserEnrolled($user->id) && !$user->isAdmin()) {
            throw new \Exception('You must be enrolled in this course to start a discussion');
        }

        $data['user_id'] = $user->id;

        return $this->discussionRepository->create($data);
    }

    /**
     * Update discussion
     */
    public function updateDiscussion(Discussion $discussion, array $data, User $user): bool
    {
        // Check permission
        if (!$this->canModify($discussion, $user)) {
            throw new \Exception('You are not authorized to update this discussion');
        }

        return $this->discussionRepository->update($discussion, $data);
    }

    /**
     * Delete discussion
     */
    public function deleteDiscussion(Discussion $discussion, User $user): bool
    {
        // Check permission
        if (!$this->canModify($discussion, $user)) {
            throw new \Exception('You are not authorized to delete this discussion');
        }

        return $this->discussionRepository->delete($discussion);
    }

    /**
     * Pin discussion (instructor/admin only)
     */
    public function pinDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can pin discussions');
        }

        return $this->discussionRepository->pin($discussion);
    }

    /**
     * Unpin discussion
     */
    public function unpinDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can unpin discussions');
        }

        return $this->discussionRepository->unpin($discussion);
    }

    /**
     * Lock discussion
     */
    public function lockDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can lock discussions');
        }

        return $this->discussionRepository->lock($discussion);
    }

    /**
     * Unlock discussion
     */
    public function unlockDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can unlock discussions');
        }

        return $this->discussionRepository->unlock($discussion);
    }

    /**
     * Toggle vote on discussion
     */
    public function toggleVote(Discussion $discussion, User $user): bool
    {
        return $this->discussionRepository->toggleVote($discussion, $user->id);
    }

    // ==================== REPLY METHODS ====================

    /**
     * Get replies for discussion
     */
    public function getReplies(Discussion $discussion, array $filters = []): LengthAwarePaginator
    {
        return $this->discussionRepository->getReplies($discussion, $filters);
    }

    /**
     * Add reply to discussion
     */
    public function addReply(Discussion $discussion, array $data, User $user): DiscussionReply
    {
        // Check if discussion is locked
        if ($discussion->is_locked && !$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('This discussion is locked');
        }

        $data['user_id'] = $user->id;

        // Extract mentions from content
        $data['mentions'] = $this->extractMentions($data['content']);

        return $this->discussionRepository->addReply($discussion, $data);
    }

    /**
     * Update reply
     */
    public function updateReply(DiscussionReply $reply, array $data, User $user): bool
    {
        // Check permission
        if (!$this->canModifyReply($reply, $user)) {
            throw new \Exception('You are not authorized to update this reply');
        }

        // Extract mentions from content
        if (isset($data['content'])) {
            $data['mentions'] = $this->extractMentions($data['content']);
        }

        return $this->discussionRepository->updateReply($reply, $data);
    }

    /**
     * Delete reply
     */
    public function deleteReply(DiscussionReply $reply, User $user): bool
    {
        // Check permission
        if (!$this->canModifyReply($reply, $user)) {
            throw new \Exception('You are not authorized to delete this reply');
        }

        return $this->discussionRepository->deleteReply($reply);
    }

    /**
     * Mark reply as solution
     */
    public function markAsSolution(DiscussionReply $reply, User $user): bool
    {
        // Only discussion author or instructor can mark solution
        if ($reply->discussion->user_id !== $user->id && !$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only the discussion author can mark a solution');
        }

        return $this->discussionRepository->markAsSolution($reply);
    }

    /**
     * Toggle vote on reply
     */
    public function toggleReplyVote(DiscussionReply $reply, User $user): bool
    {
        return $this->discussionRepository->toggleReplyVote($reply, $user->id);
    }

    // ==================== STATS METHODS ====================

    /**
     * Get discussion stats for course
     */
    public function getCourseStats(int $courseId): array
    {
        return $this->discussionRepository->getStats($courseId);
    }

    /**
     * Get user discussion stats
     */
    public function getUserStats(User $user): array
    {
        return $this->discussionRepository->getUserStats($user->id);
    }

    /**
     * Get recent activity feed
     */
    public function getActivityFeed(int $courseId, int $limit = 10): array
    {
        $recentDiscussions = Discussion::with(['user', 'course'])
            ->where('course_id', $courseId)
            ->orderBy('last_reply_at', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($d) => [
                'type' => 'discussion',
                'id' => $d->id,
                'title' => $d->title,
                'excerpt' => $d->excerpt,
                'user' => [
                    'name' => $d->user->name,
                    'avatar' => $d->user->avatar_url,
                ],
                'replies' => $d->replies_count,
                'created_at' => $d->created_at->diffForHumans(),
                'url' => route('discussions.show', $d->id),
            ]);

        $recentReplies = DiscussionReply::with(['user', 'discussion'])
            ->whereHas('discussion', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($r) => [
                'type' => 'reply',
                'id' => $r->id,
                'discussion_id' => $r->discussion_id,
                'discussion_title' => $r->discussion->title,
                'excerpt' => $r->excerpt,
                'user' => [
                    'name' => $r->user->name,
                    'avatar' => $r->user->avatar_url,
                ],
                'created_at' => $r->created_at->diffForHumans(),
                'url' => route('discussions.show', $r->discussion_id) . '#reply-' . $r->id,
            ]);

        // Merge and sort by date
        $feed = collect(array_merge($recentDiscussions->toArray(), $recentReplies->toArray()))
            ->sortByDesc(function ($item) {
                return strtotime($item['created_at']);
            })
            ->values()
            ->take($limit)
            ->toArray();

        return $feed;
    }

    // ==================== HELPER METHODS ====================

    /**
     * Check if user can modify discussion
     */
    private function canModify(Discussion $discussion, User $user): bool
    {
        return $discussion->user_id === $user->id ||
            $user->isAdmin() ||
            $user->isInstructor();
    }

    /**
     * Check if user can modify reply
     */
    private function canModifyReply(DiscussionReply $reply, User $user): bool
    {
        return $reply->user_id === $user->id ||
            $user->isAdmin() ||
            $user->isInstructor();
    }

    /**
     * Extract mentioned user IDs from content
     */
    private function extractMentions(string $content): array
    {
        preg_match_all('/@([a-zA-Z0-9_]+)/', $content, $matches);

        if (empty($matches[1])) {
            return [];
        }

        $usernames = array_unique($matches[1]);

        return User::whereIn('username', $usernames)
            ->pluck('id')
            ->toArray();
    }
}
