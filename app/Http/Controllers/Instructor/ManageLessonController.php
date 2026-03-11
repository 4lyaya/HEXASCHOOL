<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\CourseSection;
use App\Domains\Course\Requests\CreateLessonRequest;
use App\Domains\Course\Services\CourseService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManageLessonController extends Controller
{
    public function __construct(
        private CourseService $courseService
    ) {}

    public function create(Course $course): View
    {
        $this->authorize('update', $course);

        $sections = $course->sections;

        return view('instructor.lessons.create', compact('course', 'sections'));
    }

    public function store(CreateLessonRequest $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $data = $request->validated();
        $data['course_id'] = $course->id;

        $lesson = $course->lessons()->create($data);

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Lesson berhasil ditambahkan.');
    }

    public function edit(Course $course, Lesson $lesson): View
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $sections = $course->sections;

        return view('instructor.lessons.edit', compact('course', 'lesson', 'sections'));
    }

    public function update(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'section_id' => 'nullable|exists:course_sections,id',
            'type' => 'required|in:video,text,quiz',
            'video_url' => 'required_if:type,video|nullable|url',
            'video_provider' => 'required_if:type,video|nullable|in:youtube,vimeo,local',
            'duration_minutes' => 'nullable|integer|min:1',
            'is_free' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $lesson->update($request->all());

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Lesson berhasil diperbarui.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $lesson->delete();

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Lesson berhasil dihapus.');
    }

    public function reorder(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:lessons,id',
            'order.*.sort_order' => 'required|integer|min:0',
            'order.*.section_id' => 'nullable|exists:course_sections,id',
        ]);

        $this->courseService->reorderLessons($course, $request->order);

        return response()->json(['success' => true]);
    }
}
