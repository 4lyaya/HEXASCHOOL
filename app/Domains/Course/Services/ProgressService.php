<?php

namespace App\Domains\Course\Models;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Models\LessonProgress;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    /**
     * Get or create lesson progress
     */
    public function getOrCreateProgress(Enrollment $enrollment, Lesson $lesson): LessonProgress
    {
        return LessonProgress::firstOrCreate([
            'user_id' => $enrollment->user_id,
            'course_id' => $enrollment->course_id,
            'lesson_id' => $lesson->id,
            'enrollment_id' => $enrollment->id,
        ], [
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
        $progress->markAsStarted();

        return $progress;
    }

    /**
     * Mark lesson as completed
     */
    public function markLessonCompleted(Enrollment $enrollment, Lesson $lesson): LessonProgress
    {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);

        if ($progress->status !== 'completed') {
            $progress->markAsCompleted();
        }

        return $progress;
    }

    /**
     * Update video progress
     */
    public function updateVideoProgress(
        Enrollment $enrollment,
        Lesson $lesson,
        int $currentTime,
        int $duration
    ): LessonProgress {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);
        $progress->updateVideoProgress($currentTime, $duration);

        return $progress;
    }

    /**
     * Update quiz progress
     */
    public function updateQuizProgress(
        Enrollment $enrollment,
        Lesson $lesson,
        int $score,
        bool $passed
    ): LessonProgress {
        $progress = $this->getOrCreateProgress($enrollment, $lesson);
        $progress->updateQuizProgress($score, $passed);

        return $progress;
    }

    /**
     * Get lesson progress
     */
    public function getLessonProgress(Enrollment $enrollment, Lesson $lesson): ?LessonProgress
    {
        return LessonProgress::where('enrollment_id', $enrollment->id)
            ->where('lesson_id', $lesson->id)
            ->first();
    }

    /**
     * Get all lesson progress for enrollment
     */
    public function getAllProgress(Enrollment $enrollment)
    {
        return LessonProgress::where('enrollment_id', $enrollment->id)
            ->with('lesson')
            ->get()
            ->keyBy('lesson_id');
    }

    /**
     * Get course progress summary
     */
    public function getCourseProgressSummary(Enrollment $enrollment): array
    {
        $progress = $this->getAllProgress($enrollment);
        $lessons = $enrollment->course->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        $completed = 0;
        $inProgress = 0;
        $notStarted = 0;
        $totalDuration = 0;
        $watchedDuration = 0;

        foreach ($lessons as $lesson) {
            $p = $progress->get($lesson->id);

            if (!$p || $p->status === 'not_started') {
                $notStarted++;
            } elseif ($p->status === 'completed') {
                $completed++;
                $totalDuration += $lesson->duration_minutes;
                $watchedDuration += $lesson->duration_minutes;
            } elseif ($p->status === 'in_progress' || $p->status === 'almost_completed') {
                $inProgress++;
                $totalDuration += $lesson->duration_minutes;
                $watchedDuration += $p->video_current_time ? ceil($p->video_current_time / 60) : 0;
            }
        }

        return [
            'total_lessons' => $lessons->count(),
            'completed' => $completed,
            'in_progress' => $inProgress,
            'not_started' => $notStarted,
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
        return LessonProgress::where('enrollment_id', $enrollment->id)
            ->where('lesson_id', $lesson->id)
            ->delete();
    }

    /**
     * Reset all progress for enrollment
     */
    public function resetAllProgress(Enrollment $enrollment): bool
    {
        DB::beginTransaction();

        try {
            LessonProgress::where('enrollment_id', $enrollment->id)->delete();

            $enrollment->update([
                'completed_lesson_ids' => [],
                'completed_lessons' => 0,
                'progress_percentage' => 0,
                'status' => 'active',
                'completed_at' => null,
                'certificate_issued' => false,
                'certificate_issued_at' => null,
                'certificate_number' => null,
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get user's overall progress across all courses
     */
    public function getUserOverallProgress(User $user): array
    {
        $enrollments = Enrollment::where('user_id', $user->id)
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
