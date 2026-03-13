<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\CourseReviewed;
use App\Domains\Course\Events\EnrollmentCreated;
use App\Domains\Course\Events\CourseCompleted;
use App\Domains\Course\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;

class UpdateCourseStats implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private CourseRepositoryInterface $courseRepository
    ) {}

    public function handleCourseReviewed(CourseReviewed $event): void
    {
        $course = $event->review->course;

        // Update rating stats
        $course->updateRating($event->review->rating);

        Cache::forget('course.' . $course->id);
        Cache::forget('courses.featured');
    }

    public function handleEnrollmentCreated(EnrollmentCreated $event): void
    {
        $course = $event->enrollment->course;

        // Increment enrollment count
        $this->courseRepository->incrementEnrollmentCount($course);

        Cache::forget('course.' . $course->id);
    }

    public function handleCourseCompleted(CourseCompleted $event): void
    {
        // Update completion stats
        Cache::forget('course.stats.' . $event->enrollment->course_id);
    }

    public function subscribe($events): array
    {
        return [
            CourseReviewed::class => 'handleCourseReviewed',
            EnrollmentCreated::class => 'handleEnrollmentCreated',
            CourseCompleted::class => 'handleCourseCompleted',
        ];
    }
}
