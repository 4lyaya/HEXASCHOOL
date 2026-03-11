<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $instructor = auth()->user();
        $courses = $instructor->courses()->withCount('enrollments')->get();

        // Overall stats
        $totalCourses = $courses->count();
        $totalEnrollments = $courses->sum('enrollments_count');
        $totalRevenue = 0; // Implement if payment system exists
        $averageRating = $courses->avg('average_rating');

        // Enrollment trend (last 30 days)
        $enrollmentTrend = DB::table('enrollments')
            ->join('courses', 'courses.id', '=', 'enrollments.course_id')
            ->where('courses.instructor_id', $instructor->id)
            ->where('enrollments.created_at', '>=', now()->subDays(30))
            ->select(
                DB::raw('DATE(enrollments.created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'date' => \Carbon\Carbon::parse($item->date)->format('d M'),
                'count' => $item->count
            ]);

        // Course performance
        $coursePerformance = $courses->map(function ($course) {
            $enrollments = $course->enrollments;
            $completed = $enrollments->where('status', 'completed')->count();

            return [
                'id' => $course->id,
                'title' => $course->title,
                'enrollments' => $enrollments->count(),
                'completed' => $completed,
                'completion_rate' => $enrollments->count() > 0
                    ? round(($completed / $enrollments->count()) * 100, 2)
                    : 0,
                'average_rating' => $course->average_rating,
                'rating_count' => $course->rating_count,
            ];
        });

        // Top students
        $topStudents = DB::table('enrollments')
            ->join('users', 'users.id', '=', 'enrollments.user_id')
            ->join('courses', 'courses.id', '=', 'enrollments.course_id')
            ->where('courses.instructor_id', $instructor->id)
            ->where('enrollments.status', 'completed')
            ->select(
                'users.id',
                'users.name',
                'users.avatar',
                DB::raw('COUNT(enrollments.id) as courses_completed')
            )
            ->groupBy('users.id', 'users.name', 'users.avatar')
            ->orderBy('courses_completed', 'desc')
            ->limit(10)
            ->get()
            ->map(fn($student) => [
                'id' => $student->id,
                'name' => $student->name,
                'avatar' => $student->avatar ? asset('storage/' . $student->avatar) : null,
                'courses_completed' => $student->courses_completed,
            ]);

        return view('instructor.analytics.index', compact(
            'totalCourses',
            'totalEnrollments',
            'totalRevenue',
            'averageRating',
            'enrollmentTrend',
            'coursePerformance',
            'topStudents'
        ));
    }

    public function course(Course $course): View
    {
        $this->authorize('view', $course);

        $enrollments = $course->enrollments()->with('user')->get();

        $stats = [
            'total' => $enrollments->count(),
            'active' => $enrollments->where('status', 'active')->count(),
            'completed' => $enrollments->where('status', 'completed')->count(),
            'certified' => $enrollments->where('certificate_issued', true)->count(),
            'completion_rate' => $enrollments->count() > 0
                ? round(($enrollments->where('status', 'completed')->count() / $enrollments->count()) * 100, 2)
                : 0,
        ];

        // Progress distribution
        $progressRanges = [
            '0-25%' => $enrollments->whereBetween('progress_percentage', [0, 25])->count(),
            '26-50%' => $enrollments->whereBetween('progress_percentage', [26, 50])->count(),
            '51-75%' => $enrollments->whereBetween('progress_percentage', [51, 75])->count(),
            '76-99%' => $enrollments->whereBetween('progress_percentage', [76, 99])->count(),
            '100%' => $enrollments->where('progress_percentage', 100)->count(),
        ];

        // Lesson analytics
        $lessonStats = $course->lessons()
            ->withCount(['progress as completions' => function ($q) {
                $q->where('status', 'completed');
            }])
            ->get()
            ->map(fn($lesson) => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'type' => $lesson->type,
                'completions' => $lesson->completions,
                'completion_rate' => $enrollments->count() > 0
                    ? round(($lesson->completions / $enrollments->count()) * 100, 2)
                    : 0,
            ]);

        return view('instructor.analytics.course', compact('course', 'stats', 'progressRanges', 'lessonStats'));
    }
}
