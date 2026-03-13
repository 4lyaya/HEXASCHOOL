<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Quiz;
use Illuminate\Database\Eloquent\Collection;

interface QuizRepositoryInterface
{
    public function findById(int $id): ?Quiz;

    public function findByLesson(int $lessonId): ?Quiz;

    public function getByCourse(int $courseId): Collection;

    public function create(array $data): Quiz;

    public function update(Quiz $quiz, array $data): bool;

    public function delete(Quiz $quiz): bool;

    public function publish(Quiz $quiz): bool;

    public function unpublish(Quiz $quiz): bool;

    public function getQuizStats(int $quizId): array;

    public function getUserAttempts(int $quizId, int $userId): Collection;
}
