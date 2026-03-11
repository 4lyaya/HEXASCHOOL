<?php

namespace App\Http\Controllers\Student;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Services\EnrollmentService;
use App\Domains\Course\Services\ProgressService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService,
        private ProgressService $progressService
    ) {}

    public function show(Course $course, Lesson $lesson): View
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = auth()->user();
        $enrollment = $this->enrollmentService->getUserEnrollment($user, $course);

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course->slug)
                ->with('error', 'Anda harus mendaftar course ini terlebih dahulu.');
        }

        // Check if previous lessons are completed
        $previousLesson = $lesson->getPreviousLesson();
        if ($previousLesson && !$enrollment->isLessonCompleted($previousLesson->id)) {
            return redirect()->route('student.lessons.show', [$course, $previousLesson])
                ->with('warning', 'Selesaikan lesson sebelumnya terlebih dahulu.');
        }

        // Mark as started
        $this->progressService->markLessonStarted($enrollment, $lesson);

        $progress = $this->progressService->getLessonProgress($enrollment, $lesson);
        $nextLesson = $enrollment->isLessonCompleted($lesson->id) ? $lesson->getNextLesson() : null;

        $discussions = $lesson->discussions()
            ->with(['user', 'replies'])
            ->latest()
            ->limit(5)
            ->get();

        return view('student.lessons.show', compact('course', 'lesson', 'enrollment', 'progress', 'nextLesson', 'discussions'));
    }

    public function complete(Course $course, Lesson $lesson): \Illuminate\Http\RedirectResponse
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $user = auth()->user();
        $enrollment = $this->enrollmentService->getUserEnrollment($user, $course);

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course->slug)
                ->with('error', 'Anda harus mendaftar course ini terlebih dahulu.');
        }

        $this->progressService->markLessonCompleted($enrollment, $lesson);

        // Check if course is completed
        if ($enrollment->progress_percentage >= 100) {
            return redirect()->route('student.courses.show', $course->slug)
                ->with('success', 'Selamat! Anda telah menyelesaikan semua lesson. Sertifikat akan segera diterbitkan.');
        }

        $nextLesson = $lesson->getNextLesson();

        if ($nextLesson) {
            return redirect()->route('student.lessons.show', [$course, $nextLesson])
                ->with('success', 'Lesson selesai! Lanjut ke lesson berikutnya.');
        }

        return redirect()->route('student.courses.show', $course->slug)
            ->with('success', 'Lesson selesai!');
    }
}
