<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\QuizAttempt;
use App\Domains\Course\Repositories\Contracts\QuizAttemptRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuizAttemptRepository implements QuizAttemptRepositoryInterface
{
    public function findById(int $id): ?QuizAttempt
    {
        return Cache::remember('quiz_attempt.' . $id, 3600, function () use ($id) {
            return QuizAttempt::with(['user', 'quiz', 'lesson'])->find($id);
        });
    }

    public function getByUserAndQuiz(int $userId, int $quizId): Collection
    {
        return QuizAttempt::where('user_id', $userId)
            ->where('quiz_id', $quizId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByEnrollment(int $enrollmentId): Collection
    {
        return QuizAttempt::where('enrollment_id', $enrollmentId)
            ->with('quiz')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getBestAttempt(int $userId, int $quizId): ?QuizAttempt
    {
        return QuizAttempt::where('user_id', $userId)
            ->where('quiz_id', $quizId)
            ->orderBy('score', 'desc')
            ->first();
    }

    public function create(array $data): QuizAttempt
    {
        DB::beginTransaction();

        try {
            // Set attempt number
            if (!isset($data['attempt_number'])) {
                $lastAttempt = QuizAttempt::where('user_id', $data['user_id'])
                    ->where('quiz_id', $data['quiz_id'])
                    ->max('attempt_number');

                $data['attempt_number'] = ($lastAttempt ?? 0) + 1;
            }

            $attempt = QuizAttempt::create($data);

            DB::commit();
            $this->clearCache($attempt->id, $data['user_id'], $data['quiz_id']);

            return $attempt;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(QuizAttempt $attempt, array $data): bool
    {
        $updated = $attempt->update($data);

        if ($updated) {
            $this->clearCache($attempt->id, $attempt->user_id, $attempt->quiz_id);
        }

        return $updated;
    }

    public function delete(QuizAttempt $attempt): bool
    {
        $deleted = $attempt->delete();

        if ($deleted) {
            $this->clearCache($attempt->id, $attempt->user_id, $attempt->quiz_id);
        }

        return $deleted;
    }

    public function getAttemptCount(int $userId, int $quizId): int
    {
        return QuizAttempt::where('user_id', $userId)
            ->where('quiz_id', $quizId)
            ->count();
    }

    public function hasPassed(int $userId, int $quizId): bool
    {
        return QuizAttempt::where('user_id', $userId)
            ->where('quiz_id', $quizId)
            ->where('passed', true)
            ->exists();
    }

    private function clearCache(?int $attemptId = null, ?int $userId = null, ?int $quizId = null): void
    {
        if ($attemptId) {
            Cache::forget('quiz_attempt.' . $attemptId);
        }
    }
}
