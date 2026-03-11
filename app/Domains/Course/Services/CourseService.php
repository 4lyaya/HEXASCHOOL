<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Repositories\Contracts\CourseRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\LessonRepositoryInterface;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CourseService
{
    public function __construct(
        private CourseRepositoryInterface $courseRepository,
        private LessonRepositoryInterface $lessonRepository,
        private EnrollmentRepositoryInterface $enrollmentRepository
    ) {}

    /**
     * Get course by ID
     */
    public function getCourse(int $id): ?Course
    {
        return $this->courseRepository->findById($id);
    }

    /**
     * Get course by slug
     */
    public function getCourseBySlug(string $slug): ?Course
    {
        return $this->courseRepository->findBySlug($slug);
    }

    /**
     * Get published courses with filters
     */
    public function getPublishedCourses(array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->getAllPublished($filters);
    }

    /**
     * Get featured courses
     */
    public function getFeaturedCourses(int $limit = 6)
    {
        return $this->courseRepository->getFeatured($limit);
    }

    /**
     * Get courses by track
     */
    public function getCoursesByTrack(int $trackId, array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->getByTrack($trackId, $filters);
    }

    /**
     * Get courses by instructor
     */
    public function getCoursesByInstructor(int $instructorId, array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->getByInstructor($instructorId, $filters);
    }

    /**
     * Search courses
     */
    public function searchCourses(string $keyword, array $filters = []): LengthAwarePaginator
    {
        return $this->courseRepository->search($keyword, $filters);
    }

    /**
     * Create new course
     */
    public function createCourse(array $data): Course
    {
        // Generate slug if not provided
        if (!isset($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Ensure unique slug
        $data['slug'] = $this->generateUniqueSlug($data['slug']);

        return $this->courseRepository->create($data);
    }

    /**
     * Update course
     */
    public function updateCourse(Course $course, array $data): bool
    {
        // Update slug if title changed
        if (isset($data['title']) && $data['title'] !== $course->title) {
            $data['slug'] = $this->generateUniqueSlug(Str::slug($data['title']), $course->id);
        }

        return $this->courseRepository->update($course, $data);
    }

    /**
     * Delete course
     */
    public function deleteCourse(Course $course): bool
    {
        // Check if course has enrollments
        if ($course->enrollments()->count() > 0) {
            throw new \Exception('Cannot delete course with active enrollments');
        }

        return $this->courseRepository->delete($course);
    }

    /**
     * Publish course
     */
    public function publishCourse(Course $course): bool
    {
        // Validate course has at least one lesson
        if ($course->lessons()->count() === 0) {
            throw new \Exception('Course must have at least one lesson before publishing');
        }

        return $this->courseRepository->publish($course);
    }

    /**
     * Unpublish course
     */
    public function unpublishCourse(Course $course): bool
    {
        return $this->courseRepository->unpublish($course);
    }

    /**
     * Get course progress for user
     */
    public function getUserProgress(Course $course, int $userId): array
    {
        return $course->getUserProgress($userId);
    }

    /**
     * Get course statistics
     */
    public function getCourseStats(Course $course): array
    {
        $totalLessons = $course->lessons()->count();
        $totalEnrollments = $course->enrollments()->count();
        $completedEnrollments = $course->enrollments()
            ->where('status', 'completed')
            ->count();
        $certificatesIssued = $course->certificates()->count();

        $recentEnrollments = $course->enrollments()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($e) => [
                'id' => $e->id,
                'user_name' => $e->user->name,
                'user_email' => $e->user->email,
                'enrolled_at' => $e->enrolled_at->diffForHumans(),
                'progress' => $e->progress_percentage,
            ]);

        return [
            'total_lessons' => $totalLessons,
            'total_enrollments' => $totalEnrollments,
            'completed_enrollments' => $completedEnrollments,
            'certificates_issued' => $certificatesIssued,
            'completion_rate' => $totalEnrollments > 0
                ? round(($completedEnrollments / $totalEnrollments) * 100, 2)
                : 0,
            'recent_enrollments' => $recentEnrollments,
        ];
    }

    /**
     * Generate unique slug
     */
    private function generateUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $originalSlug = $slug;
        $counter = 1;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Check if slug exists
     */
    private function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $query = Course::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }
}
