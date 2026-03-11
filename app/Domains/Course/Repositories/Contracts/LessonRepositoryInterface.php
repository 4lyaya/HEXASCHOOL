<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Lesson;
use Illuminate\Database\Eloquent\Collection;

interface LessonRepositoryInterface
{
    public function findById(int $id): ?Lesson;
    public function findBySlug(int $courseId, string $slug): ?Lesson;
    public function getByCourse(int $courseId, bool $onlyPublished = true): Collection;
    public function getBySection(int $sectionId): Collection;
    public function create(array $data): Lesson;
    public function update(Lesson $lesson, array $data): bool;
    public function delete(Lesson $lesson): bool;
    public function reorder(int $courseId, array $order): void;
    public function getNextLesson(int $courseId, int $currentOrder): ?Lesson;
    public function getPreviousLesson(int $courseId, int $currentOrder): ?Lesson;
}
