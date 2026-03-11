<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Requests\CreateCourseRequest;
use App\Domains\Course\Requests\UpdateCourseRequest;
use App\Domains\Course\Services\CourseService;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageCourseController extends Controller
{
    public function __construct(
        private CourseService $courseService,
        private TrackRepositoryInterface $trackRepository
    ) {}

    public function index(Request $request): View
    {
        $instructor = auth()->user();

        $filters = [
            'is_published' => $request->get('status') === 'published' ? true : ($request->get('status') === 'draft' ? false : null),
        ];

        $courses = $this->courseService->getCoursesByInstructor($instructor->id, $filters);

        return view('instructor.courses.index', compact('courses'));
    }

    public function create(): View
    {
        $tracks = $this->trackRepository->getAllActive();

        return view('instructor.courses.create', compact('tracks'));
    }

    public function store(CreateCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['instructor_id'] = auth()->id();

        $course = $this->courseService->createCourse($data);

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Course berhasil dibuat. Silakan lengkapi konten course.');
    }

    public function edit(Course $course): View
    {
        $this->authorize('update', $course);

        $tracks = $this->trackRepository->getAllActive();

        return view('instructor.courses.edit', compact('course', 'tracks'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $this->courseService->updateCourse($course, $request->validated());

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorize('delete', $course);

        try {
            $this->courseService->deleteCourse($course);

            return redirect()->route('instructor.courses.index')
                ->with('success', 'Course berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function manage(Course $course): View
    {
        $this->authorize('update', $course);

        $course->load(['sections.lessons']);

        return view('instructor.courses.manage', compact('course'));
    }

    public function publish(Course $course): RedirectResponse
    {
        $this->authorize('publish', $course);

        try {
            $this->courseService->publishCourse($course);

            return redirect()->route('instructor.courses.manage', $course)
                ->with('success', 'Course berhasil dipublikasikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function unpublish(Course $course): RedirectResponse
    {
        $this->authorize('unpublish', $course);

        $this->courseService->unpublishCourse($course);

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Course berhasil di-unpublish.');
    }
}
