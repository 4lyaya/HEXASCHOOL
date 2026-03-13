<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ReviewRepositoryInterface
{
    public function findById(int $id): ?Review;

    public function getByCourse(int $courseId, array $filters = []): LengthAwarePaginator;

    public function getByUser(int $userId): LengthAwarePaginator;

    public function getPendingReviews(): LengthAwarePaginator;

    public function getFeaturedReviews(int $limit = 5): Collection;

    public function create(array $data): Review;

    public function update(Review $review, array $data): bool;

    public function delete(Review $review): bool;

    public function approve(Review $review, int $moderatedBy): bool;

    public function reject(Review $review, int $moderatedBy): bool;

    public function getUserReviewForCourse(int $userId, int $courseId): ?Review;

    public function getRatingDistribution(int $courseId): array;
}
