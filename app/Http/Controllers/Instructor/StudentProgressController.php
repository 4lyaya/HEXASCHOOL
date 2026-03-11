<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProgressController extends Controller
{
    public function index(Request $request): View
    {
        $instructor = auth()->user();

        $query = User::whereHas('enrollments.course', function ($q) use ($instructor) {
            $q->where('instructor_id', $instructor->id);
        })->with(['enrollments' => function ($q) use ($instructor) {
            $q->whereHas('course', fn($q) => $q->where('instructor_id', $instructor->id))
                ->with('course');
        }]);

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by course
        if ($request->filled('course_id')) {
            $query->whereHas('enrollments', fn($q) => $q->where('course_id', $request->course_id));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->whereHas('enrollments', fn($q) => $q->where('status', $request->status));
        }

        $students = $query->paginate(20);

        $courses = Course::where('instructor_id', $instructor->id)->get();

        return view('instructor.students.index', compact('students', 'courses'));
    }

    public function show(User $student): View
    {
        $instructor = auth()->user();

        // Verify student is enrolled in instructor's courses
        $enrollments = $student->enrollments()
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructor->id))
            ->with(['course', 'certificate'])
            ->get();

        if ($enrollments->isEmpty()) {
            abort(404);
        }

        $overallProgress = [
            'total_courses' => $enrollments->count(),
            'completed_courses' => $enrollments->where('status', 'completed')->count(),
            'in_progress_courses' => $enrollments->where('status', 'active')->count(),
            'certificates_earned' => $enrollments->where('certificate_issued', true)->count(),
        ];

        $recentActivities = $student->lessonProgress()
            ->whereHas('course', fn($q) => $q->where('instructor_id', $instructor->id))
            ->with(['lesson', 'course'])
            ->latest()
            ->limit(20)
            ->get();

        return view('instructor.students.show', compact('student', 'enrollments', 'overallProgress', 'recentActivities'));
    }

    public function courseProgress(Course $course, User $student): View
    {
        $this->authorize('view', $course);

        $enrollment = $student->enrollments()
            ->where('course_id', $course->id)
            ->with(['course', 'course.lessons'])
            ->first();

        if (!$enrollment) {
            abort(404);
        }

        $progress = [];
        foreach ($course->lessons as $lesson) {
            $lessonProgress = $enrollment->lessonProgress()
                ->where('lesson_id', $lesson->id)
                ->first();

            $progress[] = [
                'lesson' => $lesson,
                'progress' => $lessonProgress,
                'status' => $lessonProgress?->status ?? 'not_started',
                'completed_at' => $lessonProgress?->completed_at,
            ];
        }

        return view('instructor.students.course-progress', compact('student', 'course', 'enrollment', 'progress'));
    }
}
