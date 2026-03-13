<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Review;
use App\Domains\Course\Events\CourseReviewed;
use App\Domains\Course\Repositories\Contracts\ReviewRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class ReviewService
{
    public function __construct(
        private ReviewRepositoryInterface $reviewRepository,
        private EnrollmentRepositoryInterface $enrollmentRepository
    ) {}

    public function getCourseReviews(int $courseId, array $filters = [])
    {
        return $this->reviewRepository->getByCourse($courseId, $filters);
    }

    public function getUserReviews(User $user)
    {
        return $this->reviewRepository->getByUser($user->id);
    }

    public function getPendingReviews()
    {
        return $this->reviewRepository->getPendingReviews();
    }

    public function getFeaturedReviews(int $limit = 5)
    {
        return $this->reviewRepository->getFeaturedReviews($limit);
    }

    public function createReview(User $user, Course $course, array $data): Review
    {
        // Check if user has completed the course
        $enrollment = $this->enrollmentRepository->getUserEnrollment($user->id, $course->id);

        if (!$enrollment || $enrollment->status !== 'completed') {
            throw new \Exception('You must complete the course before reviewing');
        }

        // Check if user already reviewed
        $existingReview = $this->reviewRepository->getUserReviewForCourse($user->id, $course->id);

        if ($existingReview) {
            throw new \Exception('You have already reviewed this course');
        }

        DB::beginTransaction();

        try {
            $review = $this->reviewRepository->create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'enrollment_id' => $enrollment->id,
                'rating' => $data['rating'],
                'title' => $data['title'] ?? null,
                'content' => $data['content'],
                'pros' => $data['pros'] ?? null,
                'cons' => $data['cons'] ?? null,
                'is_verified' => true,
                'status' => 'pending', // Needs moderation
            ]);

            DB::commit();

            Event::dispatch(new CourseReviewed($review));

            return $review;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateReview(Review $review, array $data): bool
    {
        // Only allow update if still pending
        if ($review->status !== 'pending') {
            throw new \Exception('Cannot update review that has been moderated');
        }

        return $this->reviewRepository->update($review, $data);
    }

    public function deleteReview(Review $review): bool
    {
        return $this->reviewRepository->delete($review);
    }

    public function approveReview(Review $review, User $moderator): bool
    {
        if (!$moderator->isAdmin()) {
            throw new \Exception('Only admins can moderate reviews');
        }

        return $this->reviewRepository->approve($review, $moderator->id);
    }

    public function rejectReview(Review $review, User $moderator): bool
    {
        if (!$moderator->isAdmin()) {
            throw new \Exception('Only admins can moderate reviews');
        }

        return $this->reviewRepository->reject($review, $moderator->id);
    }

    public function markAsHelpful(Review $review): void
    {
        $review->markAsHelpful();
        $this->reviewRepository->update($review, []);
    }

    public function reportReview(Review $review): void
    {
        $review->report();
        $this->reviewRepository->update($review, []);
    }

    public function getRatingDistribution(Course $course): array
    {
        $distribution = $this->reviewRepository->getRatingDistribution($course->id);

        $total = array_sum($distribution);

        return [
            'average' => $course->average_rating,
            'total' => $total,
            'distribution' => $distribution,
            'percentages' => array_map(function ($count) use ($total) {
                return $total > 0 ? round(($count / $total) * 100, 2) : 0;
            }, $distribution),
        ];
    }

    public function canReview(User $user, Course $course): array
    {
        $enrollment = $this->enrollmentRepository->getUserEnrollment($user->id, $course->id);

        if (!$enrollment) {
            return [
                'can_review' => false,
                'reason' => 'You are not enrolled in this course',
            ];
        }

        if ($enrollment->status !== 'completed') {
            return [
                'can_review' => false,
                'reason' => 'You must complete the course first',
            ];
        }

        $existingReview = $this->reviewRepository->getUserReviewForCourse($user->id, $course->id);

        if ($existingReview) {
            return [
                'can_review' => false,
                'reason' => 'You have already reviewed this course',
                'review_id' => $existingReview->id,
            ];
        }

        return [
            'can_review' => true,
        ];
    }
}
