<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\EnrollmentCreated;
use App\Notifications\EnrollmentConfirmed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendEnrollmentConfirmation implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(EnrollmentCreated $event): void
    {
        try {
            $user = $event->enrollment->user;
            $course = $event->enrollment->course;

            $user->notify(new EnrollmentConfirmed($event->enrollment));

            Log::info('Enrollment confirmation sent', [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'enrollment_id' => $event->enrollment->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send enrollment confirmation', [
                'enrollment_id' => $event->enrollment->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
