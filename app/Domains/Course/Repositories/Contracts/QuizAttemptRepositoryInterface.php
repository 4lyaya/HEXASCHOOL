<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\QuizAttempt;
use Illuminate\Database\Eloquent\Collection;

interface QuizAttemptRepositoryInterface
{
    public function findById(int $id): ?QuizAttempt;

    public function getByUserAndQuiz(int $userId, int $quizId): Collection;

    public function getByEnrollment(int $enrollmentId): Collection;

    public function getBestAttempt(int $userId, int $quizId): ?QuizAttempt;

    public function create(array $data): QuizAttempt;

    public function update(QuizAttempt $attempt, array $data): bool;

    public function delete(QuizAttempt $attempt): bool;

    public function getAttemptCount(int $userId, int $quizId): int;

    public function hasPassed(int $userId, int $quizId): bool;
}
