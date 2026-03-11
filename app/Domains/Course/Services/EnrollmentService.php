<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\Lesson;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Domains\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentService
{
    public function __construct(
        private EnrollmentRepositoryInterface $enrollmentRepository,
        private ProgressService $progressService,
        private CertificateService $certificateService
    ) {}

    /**
     * Enroll user in course
     */
    public function enroll(User $user, Course $course, array $data = []): Enrollment
    {
        // Check if already enrolled
        $existing = $this->enrollmentRepository->getUserEnrollment($user->id, $course->id);

        if ($existing) {
            throw new \Exception('You are already enrolled in this course');
        }

        // Check if course is published
        if (!$course->is_published) {
            throw new \Exception('This course is not available for enrollment');
        }

        return $this->enrollmentRepository->create($user->id, $course->id, $data);
    }

    /**
     * Get user enrollments
     */
    public function getUserEnrollments(User $user, string $status = null): LengthAwarePaginator
    {
        return $this->enrollmentRepository->getUserEnrollments($user->id, $status);
    }

    /**
     * Get course enrollments
     */
    public function getCourseEnrollments(Course $course, string $status = null): LengthAwarePaginator
    {
        return $this->enrollmentRepository->getCourseEnrollments($course->id, $status);
    }

    /**
     * Get user enrollment for specific course
     */
    public function getUserEnrollment(User $user, Course $course): ?Enrollment
    {
        return $this->enrollmentRepository->getUserEnrollment($user->id, $course->id);
    }

    /**
     * Check if user is enrolled
     */
    public function isEnrolled(User $user, Course $course): bool
    {
        return $this->getUserEnrollment($user, $course) !== null;
    }

    /**
     * Update enrollment
     */
    public function updateEnrollment(Enrollment $enrollment, array $data): bool
    {
        return $this->enrollmentRepository->update($enrollment, $data);
    }

    /**
     * Cancel enrollment
     */
    public function cancelEnrollment(Enrollment $enrollment): bool
    {
        if ($enrollment->status === 'completed') {
            throw new \Exception('Cannot cancel a completed enrollment');
        }

        return $this->enrollmentRepository->update($enrollment, [
            'status' => 'cancelled'
        ]);
    }

    /**
     * Complete lesson
     */
    public function completeLesson(Enrollment $enrollment, Lesson $lesson): void
    {
        // Validate lesson belongs to course
        if ($lesson->course_id !== $enrollment->course_id) {
            throw new \Exception('Lesson does not belong to this course');
        }

        // Mark lesson as completed via progress service
        $this->progressService->markLessonCompleted($enrollment, $lesson);
    }

    /**
     * Get next lesson
     */
    public function getNextLesson(Enrollment $enrollment): ?Lesson
    {
        $completedIds = $enrollment->completed_lesson_ids ?? [];

        return Lesson::where('course_id', $enrollment->course_id)
            ->where('is_published', true)
            ->whereNotIn('id', $completedIds)
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Get enrollment progress details
     */
    public function getProgressDetails(Enrollment $enrollment): array
    {
        $completedIds = $enrollment->completed_lesson_ids ?? [];
        $allLessons = $enrollment->course->lessons()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        $lessons = $allLessons->map(function ($lesson) use ($completedIds) {
            return [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'type' => $lesson->type,
                'completed' => in_array($lesson->id, $completedIds),
                'url' => route('student.lessons.show', [
                    'course' => $lesson->course_id,
                    'lesson' => $lesson->id
                ]),
            ];
        });

        return [
            'enrollment' => $enrollment,
            'lessons' => $lessons,
            'completed_count' => count($completedIds),
            'total_count' => $allLessons->count(),
            'next_lesson' => $this->getNextLesson($enrollment),
        ];
    }

    /**
     * Issue certificate
     */
    public function issueCertificate(Enrollment $enrollment): ?string
    {
        if (!$enrollment->canIssueCertificate()) {
            throw new \Exception('Cannot issue certificate for this enrollment');
        }

        return $this->certificateService->generateForEnrollment($enrollment);
    }

    /**
     * Get enrollment stats
     */
    public function getEnrollmentStats(Course $course): array
    {
        return $this->enrollmentRepository->getStats($course->id);
    }

    /**
     * Bulk enroll users
     */
    public function bulkEnroll(array $userIds, Course $course): array
    {
        $results = [
            'success' => [],
            'failed' => [],
        ];

        DB::beginTransaction();

        try {
            foreach ($userIds as $userId) {
                try {
                    $user = User::find($userId);
                    if (!$user) {
                        $results['failed'][] = ['user_id' => $userId, 'reason' => 'User not found'];
                        continue;
                    }

                    $enrollment = $this->enroll($user, $course);
                    $results['success'][] = [
                        'user_id' => $userId,
                        'user_name' => $user->name,
                        'enrollment_id' => $enrollment->id,
                    ];
                } catch (\Exception $e) {
                    $results['failed'][] = ['user_id' => $userId, 'reason' => $e->getMessage()];
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk enrollment failed: ' . $e->getMessage());
            throw $e;
        }

        return $results;
    }
}
