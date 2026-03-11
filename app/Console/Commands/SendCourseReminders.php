<?php

namespace App\Console\Commands;

use App\Domains\Course\Models\Enrollment;
use App\Notifications\CourseReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendCourseReminders extends Command
{
    protected $signature = 'courses:send-reminders';
    protected $description = 'Send reminders to users with incomplete courses';

    public function handle()
    {
        $this->info('Sending course reminders...');

        // Users who haven't accessed course in 7 days
        $inactiveEnrollments = Enrollment::with(['user', 'course'])
            ->where('status', 'active')
            ->where('last_accessed_at', '<', now()->subDays(7))
            ->where('progress_percentage', '<', 100)
            ->get();

        $count = 0;
        foreach ($inactiveEnrollments as $enrollment) {
            try {
                $enrollment->user->notify(new CourseReminder($enrollment));
                $count++;
            } catch (\Exception $e) {
                Log::error('Failed to send reminder', [
                    'enrollment_id' => $enrollment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info("Sent {$count} course reminders.");
        Log::info('Course reminders sent', ['count' => $count]);

        return 0;
    }
}
