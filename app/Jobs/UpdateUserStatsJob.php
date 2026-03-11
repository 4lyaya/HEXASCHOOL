<?php

namespace App\Jobs;

use App\Domains\User\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateUserStatsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected User $user
    ) {}

    public function handle(): void
    {
        $enrollments = $this->user->enrollments;

        $stats = [
            'total_courses' => $enrollments->count(),
            'completed_courses' => $enrollments->where('status', 'completed')->count(),
            'in_progress_courses' => $enrollments->where('status', 'active')->count(),
            'total_lessons_completed' => $enrollments->sum(function ($e) {
                return count($e->completed_lesson_ids ?? []);
            }),
            'certificates_earned' => $this->user->certificates()->count(),
            'last_updated' => now(),
        ];

        cache()->put('user.stats.' . $this->user->id, $stats, now()->addDay());

        Log::info('User stats updated', ['user_id' => $this->user->id]);
    }
}
