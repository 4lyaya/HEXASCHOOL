<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\LessonProgress;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Repositories\Contracts\LessonProgressRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LessonProgressRepository implements LessonProgressRepositoryInterface
{
    public function findById(int $id): ?LessonProgress
    {
        return Cache::remember('lesson_progress.' . $id, 3600, function () use ($id) {
            return LessonProgress::with(['user', 'lesson', 'course'])->find($id);
        });
    }

    public function findByUserAndLesson(int $userId, int $lessonId): ?LessonProgress
    {
        return Cache::remember(
            'lesson_progress.user.' . $userId . '.lesson.' . $lessonId,
            3600,
            function () use ($userId, $lessonId) {
                return LessonProgress::where('user_id', $userId)
                    ->where('lesson_id', $lessonId)
                    ->first();
            }
        );
    }

    public function getByEnrollment(int $enrollmentId): Collection
    {
        return Cache::remember('lesson_progress.enrollment.' . $enrollmentId, 3600, function () use ($enrollmentId) {
            return LessonProgress::where('enrollment_id', $enrollmentId)
                ->with('lesson')
                ->get();
        });
    }

    public function getByUser(int $userId): Collection
    {
        return LessonProgress::where('user_id', $userId)
            ->with(['lesson', 'course'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function create(array $data): LessonProgress
    {
        DB::beginTransaction();

        try {
            $progress = LessonProgress::create($data);

            DB::commit();
            $this->clearCache($progress->id, $progress->user_id, $progress->lesson_id);

            return $progress;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(LessonProgress $progress, array $data): bool
    {
        $updated = $progress->update($data);

        if ($updated) {
            $this->clearCache($progress->id, $progress->user_id, $progress->lesson_id);
        }

        return $updated;
    }

    public function delete(LessonProgress $progress): bool
    {
        $deleted = $progress->delete();

        if ($deleted) {
            $this->clearCache($progress->id, $progress->user_id, $progress->lesson_id);
        }

        return $deleted;
    }

    public function markAsCompleted(int $enrollmentId, int $lessonId): bool
    {
        DB::beginTransaction();

        try {
            $progress = LessonProgress::where('enrollment_id', $enrollmentId)
                ->where('lesson_id', $lessonId)
                ->first();

            if (!$progress) {
                $progress = $this->create([
                    'enrollment_id' => $enrollmentId,
                    'lesson_id' => $lessonId,
                    'status' => 'completed',
                    'progress_percentage' => 100,
                    'completed_at' => now(),
                ]);
            } else {
                $progress->update([
                    'status' => 'completed',
                    'progress_percentage' => 100,
                    'completed_at' => now(),
                ]);
            }

            // Update enrollment progress
            $enrollment = Enrollment::find($enrollmentId);
            if ($enrollment) {
                $enrollment->updateProgress($lessonId);
            }

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getCompletedLessonsCount(int $enrollmentId): int
    {
        return LessonProgress::where('enrollment_id', $enrollmentId)
            ->where('status', 'completed')
            ->count();
    }

    public function getCourseProgress(int $userId, int $courseId): array
    {
        $progress = LessonProgress::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->get();

        $total = $progress->count();
        $completed = $progress->where('status', 'completed')->count();
        $inProgress = $progress->where('status', 'in_progress')->count();

        return [
            'total_lessons' => $total,
            'completed' => $completed,
            'in_progress' => $inProgress,
            'not_started' => $total - $completed - $inProgress,
            'percentage' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
        ];
    }

    private function clearCache(?int $progressId = null, ?int $userId = null, ?int $lessonId = null): void
    {
        if ($progressId) {
            Cache::forget('lesson_progress.' . $progressId);
        }

        if ($userId && $lessonId) {
            Cache::forget('lesson_progress.user.' . $userId . '.lesson.' . $lessonId);
        }
    }
}
