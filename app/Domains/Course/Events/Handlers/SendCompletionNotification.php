<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\CourseCompleted;
use App\Notifications\CourseCompleted as CourseCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendCompletionNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(CourseCompleted $event): void
    {
        $user = $event->enrollment->user;

        // Send notification to user
        $user->notify(new CourseCompletedNotification($event->enrollment));

        // Send notification to instructor
        $instructor = $event->enrollment->course->instructor;
        if ($instructor) {
            Notification::send($instructor, new CourseCompletedNotification($event->enrollment, 'instructor'));
        }
    }
}
