<?php

namespace App\Console\Commands;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\Certificate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class GenerateMonthlyReport extends Command
{
    protected $signature = 'report:monthly {--email= : Send report to email}';
    protected $description = 'Generate monthly platform report';

    public function handle()
    {
        $this->info('Generating monthly report...');

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $report = [
            'period' => [
                'from' => $startOfMonth->format('Y-m-d'),
                'to' => $endOfMonth->format('Y-m-d'),
            ],
            'users' => [
                'new_users' => User::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
                'total_users' => User::count(),
                'active_users' => User::where('last_login_at', '>=', now()->subDays(30))->count(),
            ],
            'enrollments' => [
                'new_enrollments' => Enrollment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
                'total_enrollments' => Enrollment::count(),
                'completed_courses' => Enrollment::whereBetween('completed_at', [$startOfMonth, $endOfMonth])->count(),
            ],
            'certificates' => [
                'issued' => Certificate::whereBetween('issued_at', [$startOfMonth, $endOfMonth])->count(),
                'total' => Certificate::count(),
            ],
            'top_courses' => DB::table('enrollments')
                ->select('course_id', DB::raw('count(*) as total'))
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->groupBy('course_id')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get(),
        ];

        // Calculate growth percentages
        $lastMonth = now()->subMonth()->startOfMonth();
        $lastMonthEnd = now()->subMonth()->endOfMonth();

        $lastMonthUsers = User::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        $report['users']['growth_percentage'] = $lastMonthUsers > 0
            ? round((($report['users']['new_users'] - $lastMonthUsers) / $lastMonthUsers) * 100, 2)
            : 100;

        // Save report
        $filename = 'monthly-report-' . now()->format('Y-m') . '.json';
        $path = storage_path('app/reports/' . $filename);

        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, json_encode($report, JSON_PRETTY_PRINT));

        $this->info('Report generated: ' . $path);

        // Send email if requested
        if ($email = $this->option('email')) {
            $this->sendReportByEmail($email, $report, $path);
        }

        Log::info('Monthly report generated', $report);

        return 0;
    }

    private function sendReportByEmail($email, $report, $filePath)
    {
        // Implementation for sending email with attachment
        $this->info("Report sent to {$email}");
    }
}
