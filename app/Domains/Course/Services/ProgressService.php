<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\LessonProgress;
use App\Domains\Course\Repositories\Contracts\LessonProgressRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProgressService
{
    public function __construct(
        private LessonProgressRepositoryInterface $lessonProgressRepository
    ) {}

    /**
     * Get or create lesson progress
     */
    public function getOrCreateProgress(Enrollment $enrollment, Lesson $lesson): LessonProgress
    {
        return $this->lessonProgressRepository->findByUserAndLesson($enrollment->user_id, $lesson->id)
            ?? $this->lessonProgressRepository->create([
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'lesson_id' => $lesson->id,
                'enrollment_id' => $enrollment->id,
                'status' => 'not_started',
                'progress_percentage' => 0,
            ]);
    }

    /**
     * Mark lesson as started
     */
    public function markLessonStarted(Enrollment $enrollment, Lesson $lesson): LessonProgress
    {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);

        if ($progress->status === 'not_started') {
            $this->lessonProgressRepository->update($progress, [
                'status' => 'in_progress'
            ]);
        }

        return $progress;
    }

    /**
     * Mark lesson as completed
     */
    public function markLessonCompleted(Enrollment $enrollment, Lesson $lesson): LessonProgress
    {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);

        if ($progress->status !== 'completed') {
            $this->lessonProgressRepository->markAsCompleted($enrollment->id, $lesson->id);

            // Update enrollment progress
            $enrollment->refresh();
        }

        return $progress->fresh();
    }

    /**
     * Update video progress
     */
    public function updateVideoProgress(Enrollment $enrollment, Lesson $lesson, int $currentTime, int $duration): LessonProgress
    {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);

        $percentage = $duration > 0 ? min(round(($currentTime / $duration) * 100), 99) : 0;

        $data = [
            'video_current_time' => $currentTime,
            'progress_percentage' => $percentage,
            'last_position_seconds' => $currentTime,
        ];

        if ($percentage > 0 && $progress->status === 'not_started') {
            $data['status'] = 'in_progress';
        }

        if ($percentage >= 90 && $progress->status !== 'completed') {
            // Auto-complete if watched 90%
            $this->lessonProgressRepository->markAsCompleted($enrollment->id, $lesson->id);
            return $progress->fresh();
        }

        $this->lessonProgressRepository->update($progress, $data);

        return $progress;
    }

    /**
     * Update quiz progress
     */
    public function updateQuizProgress(Enrollment $enrollment, Lesson $lesson, int $score, bool $passed): LessonProgress
    {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);

        $data = [
            'quiz_score' => $score,
            'quiz_passed' => $passed,
            'quiz_attempts' => ($progress->quiz_attempts ?? 0) + 1,
        ];

        if ($passed) {
            $data['status'] = 'completed';
            $data['progress_percentage'] = 100;
            $data['completed_at'] = now();

            $this->lessonProgressRepository->update($progress, $data);
            $this->lessonProgressRepository->markAsCompleted($enrollment->id, $lesson->id);
        } else {
            $data['progress_percentage'] = $score;
            $data['status'] = 'in_progress';
            $this->lessonProgressRepository->update($progress, $data);
        }

        return $progress->fresh();
    }

    /**
     * Get lesson progress
     */
    public function getLessonProgress(Enrollment $enrollment, Lesson $lesson): ?LessonProgress
    {
        return $this->lessonProgressRepository->findByUserAndLesson($enrollment->user_id, $lesson->id);
    }

    /**
     * Get all progress for enrollment
     */
    public function getAllProgress(Enrollment $enrollment)
    {
        return $this->lessonProgressRepository->getByEnrollment($enrollment->id);
    }

    /**
     * Get course progress summary
     */
    public function getCourseProgressSummary(Enrollment $enrollment): array
    {
        $progress = $this->getAllProgress($enrollment);
        $lessons = $enrollment->course->lessons()->where('is_published', true)->get();

        $completed = 0;
        $inProgress = 0;
        $totalDuration = 0;
        $watchedDuration = 0;

        foreach ($lessons as $lesson) {
            $p = $progress->firstWhere('lesson_id', $lesson->id);

            if (!$p || $p->status === 'not_started') {
                continue;
            } elseif ($p->status === 'completed') {
                $completed++;
                $totalDuration += $lesson->duration_minutes;
                $watchedDuration += $lesson->duration_minutes;
            } elseif (in_array($p->status, ['in_progress', 'almost_completed'])) {
                $inProgress++;
                $totalDuration += $lesson->duration_minutes;
                $watchedDuration += ceil($p->video_current_time / 60);
            }
        }

        return [
            'total_lessons' => $lessons->count(),
            'completed' => $completed,
            'in_progress' => $inProgress,
            'not_started' => $lessons->count() - $completed - $inProgress,
            'completion_percentage' => $lessons->count() > 0
                ? round(($completed / $lessons->count()) * 100, 2)
                : 0,
            'total_duration' => $totalDuration,
            'watched_duration' => $watchedDuration,
            'progress_percentage' => $totalDuration > 0
                ? round(($watchedDuration / $totalDuration) * 100, 2)
                : 0,
        ];
    }

    /**
     * Reset lesson progress
     */
    public function resetLessonProgress(Enrollment $enrollment, Lesson $lesson): bool
    {
        $progress = $this->getLessonProgress($enrollment, $lesson);

        if ($progress) {
            return $this->lessonProgressRepository->delete($progress);
        }

        return false;
    }

    /**
     * Reset all progress for enrollment
     */
    public function resetAllProgress(Enrollment $enrollment): bool
    {
        DB::beginTransaction();

        try {
            $progressList = $this->getAllProgress($enrollment);

            foreach ($progressList as $progress) {
                $this->lessonProgressRepository->delete($progress);
            }

            $enrollment->update([
                'completed_lesson_ids' => [],
                'completed_lessons' => 0,
                'progress_percentage' => 0,
                'status' => 'active',
                'completed_at' => null,
                'certificate_issued' => false,
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reset progress: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get user overall progress
     */
    public function getUserOverallProgress($user): array
    {
        $enrollments = $user->enrollments()
            ->whereIn('status', ['active', 'completed'])
            ->get();

        $totalCourses = $enrollments->count();
        $completedCourses = $enrollments->where('status', 'completed')->count();

        $totalLessons = 0;
        $completedLessons = 0;

        foreach ($enrollments as $enrollment) {
            $totalLessons += $enrollment->total_lessons;
            $completedLessons += count($enrollment->completed_lesson_ids ?? []);
        }

        return [
            'total_courses' => $totalCourses,
            'completed_courses' => $completedCourses,
            'in_progress_courses' => $totalCourses - $completedCourses,
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'overall_progress' => $totalLessons > 0
                ? round(($completedLessons / $totalLessons) * 100, 2)
                : 0,
            'certificates_earned' => $user->certificates()->count(),
        ];
    }
}
