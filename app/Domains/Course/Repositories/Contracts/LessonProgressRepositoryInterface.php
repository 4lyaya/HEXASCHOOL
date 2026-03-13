<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\LessonProgress;
use Illuminate\Database\Eloquent\Collection;

interface LessonProgressRepositoryInterface
{
    public function findById(int $id): ?LessonProgress;

    public function findByUserAndLesson(int $userId, int $lessonId): ?LessonProgress;

    public function getByEnrollment(int $enrollmentId): Collection;

    public function getByUser(int $userId): Collection;

    public function create(array $data): LessonProgress;

    public function update(LessonProgress $progress, array $data): bool;

    public function delete(LessonProgress $progress): bool;

    public function markAsCompleted(int $enrollmentId, int $lessonId): bool;

    public function getCompletedLessonsCount(int $enrollmentId): int;

    public function getCourseProgress(int $userId, int $courseId): array;
}
