<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Quiz;
use App\Domains\Course\Models\QuizAttempt;
use App\Domains\Course\Repositories\Contracts\QuizRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuizRepository implements QuizRepositoryInterface
{
    public function findById(int $id): ?Quiz
    {
        return Cache::remember('quiz.' . $id, 3600, function () use ($id) {
            return Quiz::with(['course', 'lesson'])->find($id);
        });
    }

    public function findByLesson(int $lessonId): ?Quiz
    {
        return Cache::remember('quiz.lesson.' . $lessonId, 3600, function () use ($lessonId) {
            return Quiz::where('lesson_id', $lessonId)->first();
        });
    }

    public function getByCourse(int $courseId): Collection
    {
        return Cache::remember('quizzes.course.' . $courseId, 3600, function () use ($courseId) {
            return Quiz::where('course_id', $courseId)
                ->orderBy('created_at')
                ->get();
        });
    }

    public function create(array $data): Quiz
    {
        DB::beginTransaction();

        try {
            $quiz = Quiz::create($data);

            DB::commit();
            $this->clearCache($quiz->id, $quiz->course_id);

            return $quiz;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Quiz $quiz, array $data): bool
    {
        $updated = $quiz->update($data);

        if ($updated) {
            $this->clearCache($quiz->id, $quiz->course_id);
        }

        return $updated;
    }

    public function delete(Quiz $quiz): bool
    {
        DB::beginTransaction();

        try {
            // Delete all attempts first
            $quiz->attempts()->delete();

            $deleted = $quiz->delete();

            DB::commit();
            $this->clearCache($quiz->id, $quiz->course_id);

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function publish(Quiz $quiz): bool
    {
        $updated = $quiz->update(['is_published' => true]);

        if ($updated) {
            $this->clearCache($quiz->id, $quiz->course_id);
        }

        return $updated;
    }

    public function unpublish(Quiz $quiz): bool
    {
        $updated = $quiz->update(['is_published' => false]);

        if ($updated) {
            $this->clearCache($quiz->id, $quiz->course_id);
        }

        return $updated;
    }

    public function getQuizStats(int $quizId): array
    {
        return Cache::remember('quiz.stats.' . $quizId, 1800, function () use ($quizId) {
            $attempts = QuizAttempt::where('quiz_id', $quizId);

            $totalAttempts = $attempts->count();
            $passedAttempts = $attempts->where('passed', true)->count();
            $avgScore = $attempts->avg('score');

            return [
                'total_attempts' => $totalAttempts,
                'passed_attempts' => $passedAttempts,
                'pass_rate' => $totalAttempts > 0 ? round(($passedAttempts / $totalAttempts) * 100, 2) : 0,
                'average_score' => round($avgScore ?? 0, 2),
                'unique_students' => $attempts->distinct('user_id')->count('user_id'),
            ];
        });
    }

    public function getUserAttempts(int $quizId, int $userId): Collection
    {
        return QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    private function clearCache(?int $quizId = null, ?int $courseId = null): void
    {
        if ($quizId) {
            Cache::forget('quiz.' . $quizId);
            Cache::forget('quiz.stats.' . $quizId);
        }

        if ($courseId) {
            Cache::forget('quizzes.course.' . $courseId);
        }
    }
}
