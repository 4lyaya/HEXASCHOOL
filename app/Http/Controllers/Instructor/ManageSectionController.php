<?php

namespace App\Http\Controllers\Instructor;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\CourseSection;
use App\Domains\Course\Services\SectionService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ManageSectionController extends Controller
{
    public function __construct(
        private SectionService $sectionService
    ) {}

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->sectionService->createSection($course, [
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Section berhasil ditambahkan.');
    }

    public function update(Request $request, Course $course, CourseSection $section): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($section->course_id !== $course->id) {
            abort(404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_published' => 'boolean',
        ]);

        $this->sectionService->updateSection($section, $request->all());

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Section berhasil diperbarui.');
    }

    public function destroy(Course $course, CourseSection $section): RedirectResponse
    {
        $this->authorize('update', $course);

        if ($section->course_id !== $course->id) {
            abort(404);
        }

        $this->sectionService->deleteSection($section);

        return redirect()->route('instructor.courses.manage', $course)
            ->with('success', 'Section berhasil dihapus.');
    }

    public function reorder(Request $request, Course $course): RedirectResponse
    {
        $this->authorize('update', $course);

        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:course_sections,id',
            'order.*.sort_order' => 'required|integer|min:0',
        ]);

        $this->sectionService->reorderSections($course, $request->order);

        return response()->json(['success' => true]);
    }
}
