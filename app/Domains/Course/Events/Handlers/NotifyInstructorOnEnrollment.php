<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\EnrollmentCreated;
use App\Notifications\NewEnrollment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class NotifyInstructorOnEnrollment implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(EnrollmentCreated $event): void
    {
        $instructor = $event->enrollment->course->instructor;

        if ($instructor) {
            Notification::send($instructor, new NewEnrollment($event->enrollment));
        }
    }
}
