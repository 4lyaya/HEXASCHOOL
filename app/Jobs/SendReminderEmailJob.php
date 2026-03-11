<?php

namespace App\Jobs;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Enrollment;
use App\Notifications\CourseReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReminderEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Enrollment $enrollment
    ) {}

    public function handle(): void
    {
        try {
            $this->enrollment->user->notify(new CourseReminder($this->enrollment));

            Log::info('Reminder email sent', [
                'user_id' => $this->enrollment->user_id,
                'course_id' => $this->enrollment->course_id
            ]);
        } catch (\Exception $e) {
            Log::error('Reminder email failed', [
                'enrollment_id' => $this->enrollment->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
