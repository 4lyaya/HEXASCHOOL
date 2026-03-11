<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\CourseSection;
use App\Domains\Course\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LessonRepository implements LessonRepositoryInterface
{
    public function findById(int $id): ?Lesson
    {
        return Cache::remember('lesson.' . $id, 3600, function () use ($id) {
            return Lesson::with(['course', 'section'])->find($id);
        });
    }

    public function findBySlug(int $courseId, string $slug): ?Lesson
    {
        return Cache::remember('lesson.' . $courseId . '.' . $slug, 3600, function () use ($courseId, $slug) {
            return Lesson::with(['course', 'section'])
                ->where('course_id', $courseId)
                ->where('slug', $slug)
                ->first();
        });
    }

    public function getByCourse(int $courseId, bool $onlyPublished = true): Collection
    {
        $query = Lesson::with(['section'])
            ->where('course_id', $courseId)
            ->orderBy('sort_order');

        if ($onlyPublished) {
            $query->where('is_published', true);
        }

        return $query->get();
    }

    public function getBySection(int $sectionId): Collection
    {
        return Cache::remember('lessons.section.' . $sectionId, 3600, function () use ($sectionId) {
            return Lesson::where('section_id', $sectionId)
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function create(array $data): Lesson
    {
        DB::beginTransaction();

        try {
            // Set sort order jika tidak ada
            if (!isset($data['sort_order'])) {
                $lastOrder = Lesson::where('course_id', $data['course_id'])
                    ->max('sort_order') ?? 0;
                $data['sort_order'] = $lastOrder + 1;
            }

            $lesson = Lesson::create($data);

            // Update total lessons di course
            $this->updateCourseLessonCount($data['course_id']);

            // Update section counts jika ada section_id
            if (isset($data['section_id'])) {
                $this->updateSectionCounts($data['section_id']);
            }

            DB::commit();
            $this->clearCache($lesson->id, $data['course_id']);

            return $lesson;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Lesson $lesson, array $data): bool
    {
        DB::beginTransaction();

        try {
            $oldSectionId = $lesson->section_id;
            $updated = $lesson->update($data);

            // Update counts if section changed
            if ($updated && isset($data['section_id']) && $data['section_id'] != $oldSectionId) {
                if ($oldSectionId) {
                    $this->updateSectionCounts($oldSectionId);
                }
                if (isset($data['section_id'])) {
                    $this->updateSectionCounts($data['section_id']);
                }
            }

            DB::commit();
            $this->clearCache($lesson->id, $lesson->course_id);

            return $updated;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Lesson $lesson): bool
    {
        DB::beginTransaction();

        try {
            $courseId = $lesson->course_id;
            $sectionId = $lesson->section_id;

            $deleted = $lesson->delete();

            if ($deleted) {
                // Reorder remaining lessons
                $this->reorderAfterDelete($courseId, $lesson->sort_order);

                // Update counts
                $this->updateCourseLessonCount($courseId);
                if ($sectionId) {
                    $this->updateSectionCounts($sectionId);
                }
            }

            DB::commit();
            $this->clearCache(null, $courseId);

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function reorder(int $courseId, array $order): void
    {
        DB::beginTransaction();

        try {
            foreach ($order as $item) {
                Lesson::where('id', $item['id'])
                    ->where('course_id', $courseId)
                    ->update([
                        'sort_order' => $item['sort_order'],
                        'section_id' => $item['section_id'] ?? null,
                    ]);
            }

            DB::commit();
            $this->clearCache(null, $courseId);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getNextLesson(int $courseId, int $currentOrder): ?Lesson
    {
        return Lesson::where('course_id', $courseId)
            ->where('is_published', true)
            ->where('sort_order', '>', $currentOrder)
            ->orderBy('sort_order')
            ->first();
    }

    public function getPreviousLesson(int $courseId, int $currentOrder): ?Lesson
    {
        return Lesson::where('course_id', $courseId)
            ->where('is_published', true)
            ->where('sort_order', '<', $currentOrder)
            ->orderBy('sort_order', 'desc')
            ->first();
    }

    private function updateCourseLessonCount(int $courseId): void
    {
        $count = Lesson::where('course_id', $courseId)
            ->where('is_published', true)
            ->count();

        \App\Domains\Course\Models\Course::where('id', $courseId)
            ->update(['total_lessons' => $count]);
    }

    private function updateSectionCounts(int $sectionId): void
    {
        $section = CourseSection::find($sectionId);
        if ($section) {
            $section->updateLessonCounts();
        }
    }

    private function reorderAfterDelete(int $courseId, int $deletedOrder): void
    {
        Lesson::where('course_id', $courseId)
            ->where('sort_order', '>', $deletedOrder)
            ->decrement('sort_order');
    }

    private function clearCache(?int $lessonId = null, ?int $courseId = null): void
    {
        if ($lessonId) {
            Cache::forget('lesson.' . $lessonId);
        }

        if ($courseId) {
            Cache::forget('lessons.course.' . $courseId);
            Cache::forget('course.' . $courseId);
        }
    }
}
