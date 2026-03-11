<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Services\CourseService;
use App\Domains\Course\Services\EnrollmentService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private CourseService $courseService,
        private EnrollmentService $enrollmentService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['track_id', 'level', 'is_free', 'sort']);
        $courses = $this->courseService->getPublishedCourses($filters);

        return view('student.courses.index', compact('courses'));
    }

    public function show(string $slug): View
    {
        $course = $this->courseService->getCourseBySlug($slug);

        if (!$course) {
            abort(404);
        }

        $user = auth()->user();
        $enrollment = null;
        $progress = null;

        if ($user) {
            $enrollment = $this->enrollmentService->getUserEnrollment($user, $course);
            if ($enrollment) {
                $progress = $this->enrollmentService->getProgressDetails($enrollment);
            }
        }

        $course->load(['track', 'instructor', 'sections.lessons' => function ($q) {
            $q->where('is_published', true);
        }]);

        return view('student.courses.show', compact('course', 'enrollment', 'progress'));
    }

    public function myCourses(Request $request): View
    {
        $user = $request->user();
        $status = $request->get('status');

        $enrollments = $this->enrollmentService->getUserEnrollments($user, $status);

        return view('student.courses.my-courses', compact('enrollments'));
    }

    public function enroll(Course $course): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->enrollmentService->enroll(auth()->user(), $course);

            return redirect()->route('student.courses.show', $course->slug)
                ->with('success', 'Selamat! Anda berhasil mendaftar course ini.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
