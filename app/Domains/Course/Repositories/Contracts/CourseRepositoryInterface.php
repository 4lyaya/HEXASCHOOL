<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Course;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function findById(int $id): ?Course;
    public function findBySlug(string $slug): ?Course;
    public function getAllPublished(array $filters = []): LengthAwarePaginator;
    public function getFeatured(int $limit = 6): Collection;
    public function getByTrack(int $trackId, array $filters = []): LengthAwarePaginator;
    public function getByInstructor(int $instructorId, array $filters = []): LengthAwarePaginator;
    public function search(string $keyword, array $filters = []): LengthAwarePaginator;
    public function create(array $data): Course;
    public function update(Course $course, array $data): bool;
    public function delete(Course $course): bool;
    public function publish(Course $course): bool;
    public function unpublish(Course $course): bool;
    public function incrementEnrollmentCount(Course $course): void;
    public function updateRating(Course $course, float $rating): void;
}
