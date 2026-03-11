<?php

namespace App\Console\Commands;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Enrollment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalculateUserStats extends Command
{
    protected $signature = 'users:calculate-stats {--user= : Specific user ID}';
    protected $description = 'Calculate and update user statistics';

    public function handle()
    {
        $userId = $this->option('user');

        if ($userId) {
            $this->calculateForUser($userId);
        } else {
            $users = User::all();
            $bar = $this->output->createProgressBar($users->count());

            foreach ($users as $user) {
                $this->calculateForUser($user->id);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
        }

        $this->info('User statistics calculated successfully!');
    }

    private function calculateForUser(int $userId)
    {
        $user = User::find($userId);
        if (!$user) return;

        $enrollments = Enrollment::where('user_id', $userId)->get();

        $stats = [
            'total_courses' => $enrollments->count(),
            'completed_courses' => $enrollments->where('status', 'completed')->count(),
            'in_progress_courses' => $enrollments->where('status', 'active')->count(),
            'total_lessons_completed' => $enrollments->sum(function ($e) {
                return count($e->completed_lesson_ids ?? []);
            }),
            'certificates_earned' => $user->certificates()->count(),
        ];

        // Simpan ke cache atau table stats
        cache()->put('user.stats.' . $userId, $stats, now()->addDay());

        Log::info('User stats calculated', ['user_id' => $userId, 'stats' => $stats]);
    }
}
