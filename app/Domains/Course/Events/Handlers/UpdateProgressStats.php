<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\LessonCompleted;
use App\Domains\Course\Events\CourseCompleted;
use App\Domains\Course\Events\EnrollmentCreated;
use App\Domains\Course\Services\ProgressService;
use Illuminate\Events\Dispatcher;

class UpdateProgressStats
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            EnrollmentCreated::class => 'onEnrollmentCreated',
            LessonCompleted::class => 'onLessonCompleted',
            CourseCompleted::class => 'onCourseCompleted',
        ];
    }

    public function onEnrollmentCreated(EnrollmentCreated $event): void
    {
        // Log enrollment or update stats
        activity()
            ->performedOn($event->enrollment->course)
            ->causedBy($event->enrollment->user)
            ->log('enrolled');
    }

    public function onLessonCompleted(LessonCompleted $event): void
    {
        // Update course stats
        $enrollment = $event->progress->enrollment;

        if ($enrollment) {
            $progress = $this->progressService->getCourseProgressSummary($enrollment);

            // Could broadcast progress update via websocket
            broadcast(new \App\Events\ProgressUpdated($enrollment, $progress));
        }
    }

    public function onCourseCompleted(CourseCompleted $event): void
    {
        // Update user stats
        $user = $event->enrollment->user;

        // Could update leaderboard or achievements
    }
}
