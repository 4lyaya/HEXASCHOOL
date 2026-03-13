<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Review;
use App\Domains\Course\Repositories\Contracts\ReviewRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReviewRepository implements ReviewRepositoryInterface
{
    public function findById(int $id): ?Review
    {
        return Cache::remember('review.' . $id, 3600, function () use ($id) {
            return Review::with(['user', 'course'])->find($id);
        });
    }

    public function getByCourse(int $courseId, array $filters = []): LengthAwarePaginator
    {
        $query = Review::with(['user'])
            ->where('course_id', $courseId);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['rating'])) {
            $query->where('rating', $filters['rating']);
        }

        if (isset($filters['verified']) && $filters['verified']) {
            $query->where('is_verified', true);
        }

        $sort = $filters['sort'] ?? 'latest';
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'highest':
                $query->orderBy('rating', 'desc');
                break;
            case 'lowest':
                $query->orderBy('rating', 'asc');
                break;
            case 'helpful':
                $query->orderBy('helpful_count', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $perPage = $filters['per_page'] ?? 15;
        return $query->paginate($perPage);
    }

    public function getByUser(int $userId): LengthAwarePaginator
    {
        return Review::with(['course'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function getPendingReviews(): LengthAwarePaginator
    {
        return Review::with(['user', 'course'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(20);
    }

    public function getFeaturedReviews(int $limit = 5): Collection
    {
        return Cache::remember('reviews.featured', 3600, function () use ($limit) {
            return Review::with(['user', 'course'])
                ->where('status', 'approved')
                ->where('is_featured', true)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function create(array $data): Review
    {
        DB::beginTransaction();

        try {
            $review = Review::create($data);

            DB::commit();
            $this->clearCache($review->id, $review->course_id);

            return $review;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Review $review, array $data): bool
    {
        $updated = $review->update($data);

        if ($updated) {
            $this->clearCache($review->id, $review->course_id);
        }

        return $updated;
    }

    public function delete(Review $review): bool
    {
        $deleted = $review->delete();

        if ($deleted) {
            $this->clearCache($review->id, $review->course_id);
        }

        return $deleted;
    }

    public function approve(Review $review, int $moderatedBy): bool
    {
        $approved = $review->approve($moderatedBy);

        if ($approved) {
            $this->clearCache($review->id, $review->course_id);
            Cache::forget('reviews.featured');
        }

        return $approved;
    }

    public function reject(Review $review, int $moderatedBy): bool
    {
        return $review->reject($moderatedBy);
    }

    public function getUserReviewForCourse(int $userId, int $courseId): ?Review
    {
        return Review::where('user_id', $userId)
            ->where('course_id', $courseId)
            ->first();
    }

    public function getRatingDistribution(int $courseId): array
    {
        return Cache::remember('review.distribution.' . $courseId, 3600, function () use ($courseId) {
            $reviews = Review::where('course_id', $courseId)
                ->where('status', 'approved')
                ->select('rating', DB::raw('count(*) as total'))
                ->groupBy('rating')
                ->get()
                ->keyBy('rating');

            $distribution = [];
            for ($i = 1; $i <= 5; $i++) {
                $distribution[$i] = $reviews[$i]->total ?? 0;
            }

            return $distribution;
        });
    }

    private function clearCache(?int $reviewId = null, ?int $courseId = null): void
    {
        if ($reviewId) {
            Cache::forget('review.' . $reviewId);
        }

        if ($courseId) {
            Cache::forget('review.distribution.' . $courseId);
        }

        Cache::forget('reviews.featured');
    }
}
