<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\CourseCompleted;
use App\Domains\Course\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateCourseRating implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private CourseRepositoryInterface $courseRepository
    ) {}

    public function handle(CourseCompleted $event): void
    {
        // Get average rating from all completed students
        $course = $event->enrollment->course;
        $newRating = $this->calculateAverageRating($course);

        $this->courseRepository->updateRating($course, $newRating);
    }

    private function calculateAverageRating($course): float
    {
        $completedEnrollments = $course->enrollments()
            ->where('status', 'completed')
            ->whereNotNull('final_grade')
            ->get();

        if ($completedEnrollments->isEmpty()) {
            return 0;
        }

        return $completedEnrollments->avg('final_grade');
    }
}
