<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Services\ProgressService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private ProgressService $progressService
    ) {}

    public function index(): View
    {
        $user = auth()->user();

        // In progress courses
        $inProgressCourses = $user->enrollments()
            ->with(['course'])
            ->where('status', 'active')
            ->orderBy('last_accessed_at', 'desc')
            ->limit(4)
            ->get();

        // Completed courses
        $completedCourses = $user->enrollments()
            ->with(['course', 'certificate'])
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->limit(4)
            ->get();

        // Recommended courses
        $recommendedCourses = $this->getRecommendedCourses($user);

        // Recent activities
        $recentActivities = $user->lessonProgress()
            ->with(['lesson', 'course'])
            ->latest()
            ->limit(10)
            ->get();

        // Overall progress
        $overallProgress = $this->progressService->getUserOverallProgress($user);

        // Certificates count
        $certificatesCount = $user->certificates()->count();

        // Discussion stats
        $discussionsCount = $user->discussions()->count();
        $repliesCount = $user->replies()->count();

        return view('student.dashboard', compact(
            'inProgressCourses',
            'completedCourses',
            'recommendedCourses',
            'recentActivities',
            'overallProgress',
            'certificatesCount',
            'discussionsCount',
            'repliesCount'
        ));
    }

    private function getRecommendedCourses($user)
    {
        // Logic untuk rekomendasi course berdasarkan track dan progress
        if ($user->track_id) {
            return \App\Domains\Course\Models\Course::where('track_id', $user->track_id)
                ->where('is_published', true)
                ->whereNotIn('id', $user->enrollments()->pluck('course_id'))
                ->limit(4)
                ->get();
        }

        return collect([]);
    }
}
