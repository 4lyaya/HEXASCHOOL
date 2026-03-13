<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Discussion;
use App\Domains\Course\Models\DiscussionReply;
use App\Domains\Course\Repositories\Contracts\DiscussionRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Domains\User\Models\User;
use App\Notifications\NewDiscussionReply;
use Illuminate\Support\Facades\Notification;

class DiscussionService
{
    public function __construct(
        private DiscussionRepositoryInterface $discussionRepository,
        private EnrollmentRepositoryInterface $enrollmentRepository
    ) {}

    public function getDiscussion(int $id): ?Discussion
    {
        $discussion = $this->discussionRepository->findById($id);

        if ($discussion) {
            $this->discussionRepository->incrementViews($discussion);
        }

        return $discussion;
    }

    public function getCourseDiscussions(int $courseId, array $filters = [])
    {
        return $this->discussionRepository->getByCourse($courseId, $filters);
    }

    public function getLessonDiscussions(int $lessonId, array $filters = [])
    {
        return $this->discussionRepository->getByLesson($lessonId, $filters);
    }

    public function getUserDiscussions(User $user)
    {
        return $this->discussionRepository->getUserDiscussions($user->id);
    }

    public function searchDiscussions(string $keyword, array $filters = [])
    {
        return $this->discussionRepository->search($keyword, $filters);
    }

    public function createDiscussion(array $data, User $user): Discussion
    {
        // Check if user is enrolled
        $enrollment = $this->enrollmentRepository->getUserEnrollment(
            $user->id,
            $data['course_id']
        );

        if (!$enrollment && !$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('You must be enrolled to start a discussion');
        }

        $data['user_id'] = $user->id;

        return $this->discussionRepository->create($data);
    }

    public function updateDiscussion(Discussion $discussion, array $data, User $user): bool
    {
        if (!$this->canModify($discussion, $user)) {
            throw new \Exception('Unauthorized to update this discussion');
        }

        return $this->discussionRepository->update($discussion, $data);
    }

    public function deleteDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$this->canModify($discussion, $user)) {
            throw new \Exception('Unauthorized to delete this discussion');
        }

        return $this->discussionRepository->delete($discussion);
    }

    public function pinDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can pin discussions');
        }

        return $this->discussionRepository->pin($discussion);
    }

    public function unpinDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can unpin discussions');
        }

        return $this->discussionRepository->unpin($discussion);
    }

    public function lockDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can lock discussions');
        }

        return $this->discussionRepository->lock($discussion);
    }

    public function unlockDiscussion(Discussion $discussion, User $user): bool
    {
        if (!$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only instructors can unlock discussions');
        }

        return $this->discussionRepository->unlock($discussion);
    }

    public function addReply(Discussion $discussion, string $content, User $user): DiscussionReply
    {
        if ($discussion->is_locked && !$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('This discussion is locked');
        }

        $mentions = $this->extractMentions($content);

        $reply = $this->discussionRepository->addReply($discussion, [
            'user_id' => $user->id,
            'content' => $content,
            'mentions' => $mentions,
        ]);

        // Notify mentioned users
        if (!empty($mentions)) {
            $mentionedUsers = User::whereIn('id', $mentions)->get();
            Notification::send($mentionedUsers, new NewDiscussionReply($reply));
        }

        return $reply;
    }

    public function markAsSolution(DiscussionReply $reply, User $user): bool
    {
        if ($reply->discussion->user_id !== $user->id && !$user->isAdmin() && !$user->isInstructor()) {
            throw new \Exception('Only the discussion author can mark a solution');
        }

        return $this->discussionRepository->markAsSolution($reply);
    }

    public function getStats(int $courseId): array
    {
        return $this->discussionRepository->getStats($courseId);
    }

    private function canModify(Discussion $discussion, User $user): bool
    {
        return $discussion->user_id === $user->id ||
            $user->isAdmin() ||
            $user->isInstructor();
    }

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
