<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CourseRepository implements CourseRepositoryInterface
{
    public function findById(int $id): ?Course
    {
        return Cache::remember('course.' . $id, 3600, function () use ($id) {
            return Course::with([
                'track',
                'instructor',
                'sections' => function ($query) {
                    $query->orderBy('sort_order')->with(['lessons' => function ($q) {
                        $q->orderBy('sort_order')->where('is_published', true);
                    }]);
                }
            ])->find($id);
        });
    }

    public function findBySlug(string $slug): ?Course
    {
        return Cache::remember('course.slug.' . $slug, 3600, function () use ($slug) {
            return Course::with(['track', 'instructor', 'sections.lessons'])
                ->where('slug', $slug)
                ->first();
        });
    }

    public function getAllPublished(array $filters = []): LengthAwarePaginator
    {
        $query = Course::with(['track', 'instructor'])
            ->where('is_published', true);

        if (isset($filters['track_id'])) {
            $query->where('track_id', $filters['track_id']);
        }

        if (isset($filters['level'])) {
            $query->where('level', $filters['level']);
        }

        if (isset($filters['is_free'])) {
            $query->where('is_free', $filters['is_free']);
        }

        if (isset($filters['sort'])) {
            switch ($filters['sort']) {
                case 'popular':
                    $query->orderBy('enrollment_count', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'rating':
                    $query->orderBy('average_rating', 'desc');
                    break;
                default:
                    $query->orderBy('sort_order');
            }
        } else {
            $query->orderBy('sort_order');
        }

        $perPage = $filters['per_page'] ?? 12;

        return $query->paginate($perPage);
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return Cache::remember('courses.featured', 3600, function () use ($limit) {
            return Course::with(['track', 'instructor'])
                ->where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->limit($limit)
                ->get();
        });
    }

    public function getByTrack(int $trackId, array $filters = []): LengthAwarePaginator
    {
        $filters['track_id'] = $trackId;
        return $this->getAllPublished($filters);
    }

    public function getByInstructor(int $instructorId, array $filters = []): LengthAwarePaginator
    {
        $query = Course::with(['track'])
            ->where('instructor_id', $instructorId);

        if (isset($filters['is_published'])) {
            $query->where('is_published', $filters['is_published']);
        }

        $perPage = $filters['per_page'] ?? 12;

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function search(string $keyword, array $filters = []): LengthAwarePaginator
    {
        $query = Course::with(['track', 'instructor'])
            ->where('is_published', true)
            ->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%")
                    ->orWhereJsonContains('tags', $keyword);
            });

        if (isset($filters['track_id'])) {
            $query->where('track_id', $filters['track_id']);
        }

        $perPage = $filters['per_page'] ?? 12;

        return $query->orderBy('relevance', 'desc')
            ->orderBy('enrollment_count', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): Course
    {
        DB::beginTransaction();

        try {
            $course = Course::create($data);

            if (isset($data['sections'])) {
                foreach ($data['sections'] as $index => $sectionData) {
                    $sectionData['sort_order'] = $index;
                    $course->sections()->create($sectionData);
                }
            }

            DB::commit();
            $this->clearCache();

            return $course;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Course $course, array $data): bool
    {
        DB::beginTransaction();

        try {
            $updated = $course->update($data);

            if (isset($data['sections'])) {
                // Sync sections
                $existingSectionIds = $course->sections()->pluck('id')->toArray();
                $updatedSectionIds = [];

                foreach ($data['sections'] as $index => $sectionData) {
                    if (isset($sectionData['id']) && in_array($sectionData['id'], $existingSectionIds)) {
                        // Update existing
                        $section = $course->sections()->find($sectionData['id']);
                        $sectionData['sort_order'] = $index;
                        $section->update($sectionData);
                        $updatedSectionIds[] = $sectionData['id'];
                    } else {
                        // Create new
                        $sectionData['sort_order'] = $index;
                        $section = $course->sections()->create($sectionData);
                        $updatedSectionIds[] = $section->id;
                    }
                }

                // Delete removed sections
                $toDelete = array_diff($existingSectionIds, $updatedSectionIds);
                if (!empty($toDelete)) {
                    $course->sections()->whereIn('id', $toDelete)->delete();
                }
            }

            DB::commit();
            $this->clearCache($course->id);

            return $updated;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Course $course): bool
    {
        $deleted = $course->delete();

        if ($deleted) {
            $this->clearCache($course->id);
        }

        return $deleted;
    }

    public function publish(Course $course): bool
    {
        $updated = $course->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        if ($updated) {
            $this->clearCache($course->id);
        }

        return $updated;
    }

    public function unpublish(Course $course): bool
    {
        $updated = $course->update([
            'is_published' => false,
            'published_at' => null,
        ]);

        if ($updated) {
            $this->clearCache($course->id);
        }

        return $updated;
    }

    public function incrementEnrollmentCount(Course $course): void
    {
        $course->increment('enrollment_count');
        $this->clearCache($course->id);
    }

    public function updateRating(Course $course, float $rating): void
    {
        $course->updateRating($rating);
        $this->clearCache($course->id);
    }

    private function clearCache(int $id = null): void
    {
        if ($id) {
            Cache::forget('course.' . $id);
        }

        Cache::forget('courses.featured');
        // Hapus cache lain yang relevan
    }
}
