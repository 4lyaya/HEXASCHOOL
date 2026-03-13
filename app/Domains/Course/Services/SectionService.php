<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\CourseSection;
use App\Domains\Course\Models\Lesson;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SectionService
{
    /**
     * Create new section
     */
    public function createSection(Course $course, array $data): CourseSection
    {
        // Set sort order if not provided
        if (!isset($data['sort_order'])) {
            $lastOrder = $course->sections()->max('sort_order') ?? 0;
            $data['sort_order'] = $lastOrder + 1;
        }

        $section = $course->sections()->create($data);

        Cache::forget('course.' . $course->id);

        return $section;
    }

    /**
     * Update section
     */
    public function updateSection(CourseSection $section, array $data): bool
    {
        $updated = $section->update($data);

        if ($updated) {
            Cache::forget('course.' . $section->course_id);
        }

        return $updated;
    }

    /**
     * Delete section
     */
    public function deleteSection(CourseSection $section): bool
    {
        DB::beginTransaction();

        try {
            // Move lessons to no section or delete them?
            $section->lessons()->update(['section_id' => null]);

            $deleted = $section->delete();

            // Reorder remaining sections
            $this->reorderAfterDelete($section->course_id, $section->sort_order);

            DB::commit();

            Cache::forget('course.' . $section->course_id);

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reorder sections
     */
    public function reorderSections(Course $course, array $order): void
    {
        DB::beginTransaction();

        try {
            foreach ($order as $item) {
                CourseSection::where('id', $item['id'])
                    ->where('course_id', $course->id)
                    ->update(['sort_order' => $item['sort_order']]);
            }

            DB::commit();
            Cache::forget('course.' . $course->id);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Move lesson to section
     */
    public function moveLessonToSection(Lesson $lesson, ?int $sectionId): bool
    {
        $oldSectionId = $lesson->section_id;

        $updated = $lesson->update(['section_id' => $sectionId]);

        if ($updated) {
            // Update counts for old section
            if ($oldSectionId) {
                $oldSection = CourseSection::find($oldSectionId);
                if ($oldSection) {
                    $oldSection->updateLessonCounts();
                }
            }

            // Update counts for new section
            if ($sectionId) {
                $newSection = CourseSection::find($sectionId);
                if ($newSection) {
                    $newSection->updateLessonCounts();
                }
            }

            Cache::forget('course.' . $lesson->course_id);
        }

        return $updated;
    }

    /**
     * Get section with lessons
     */
    public function getSectionWithLessons(CourseSection $section): CourseSection
    {
        return $section->load(['lessons' => function ($query) {
            $query->orderBy('sort_order');
        }]);
    }

    /**
     * Get section progress for user
     */
    public function getSectionProgress(CourseSection $section, int $userId): array
    {
        $lessons = $section->lessons()->where('is_published', true)->get();
        $totalLessons = $lessons->count();

        $completedLessons = 0;
        foreach ($lessons as $lesson) {
            if ($lesson->course->isUserEnrolled($userId)) {
                $enrollment = $lesson->course->getUserEnrollment($userId);
                if ($enrollment && $enrollment->isLessonCompleted($lesson->id)) {
                    $completedLessons++;
                }
            }
        }

        return [
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'percentage' => $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100, 2) : 0,
        ];
    }

    /**
     * Duplicate section (for course cloning)
     */
    public function duplicateSection(CourseSection $section, Course $newCourse): CourseSection
    {
        $newSection = $section->replicate();
        $newSection->course_id = $newCourse->id;
        $newSection->save();

        // Duplicate lessons
        foreach ($section->lessons as $lesson) {
            $newLesson = $lesson->replicate();
            $newLesson->course_id = $newCourse->id;
            $newLesson->section_id = $newSection->id;
            $newLesson->save();
        }

        return $newSection;
    }

    /**
     * Reorder sections after deletion
     */
    private function reorderAfterDelete(int $courseId, int $deletedOrder): void
    {
        CourseSection::where('course_id', $courseId)
            ->where('sort_order', '>', $deletedOrder)
            ->decrement('sort_order');
    }
}
