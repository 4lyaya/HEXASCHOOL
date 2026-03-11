<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Models\Certificate;
use App\Domains\Course\Models\Course;
use App\Domains\Course\Repositories\Contracts\EnrollmentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentRepository implements EnrollmentRepositoryInterface
{
    public function findById(int $id): ?Enrollment
    {
        return Cache::remember('enrollment.' . $id, 3600, function () use ($id) {
            return Enrollment::with(['user', 'course', 'certificate'])->find($id);
        });
    }

    public function getUserEnrollment(int $userId, int $courseId): ?Enrollment
    {
        return Cache::remember('enrollment.user.' . $userId . '.course.' . $courseId, 3600, function () use ($userId, $courseId) {
            return Enrollment::with(['course', 'certificate'])
                ->where('user_id', $userId)
                ->where('course_id', $courseId)
                ->first();
        });
    }

    public function getUserEnrollments(int $userId, string $status = null): LengthAwarePaginator
    {
        $query = Enrollment::with(['course.track', 'course.instructor'])
            ->where('user_id', $userId);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('enrolled_at', 'desc')->paginate(12);
    }

    public function getCourseEnrollments(int $courseId, string $status = null): LengthAwarePaginator
    {
        $query = Enrollment::with(['user'])
            ->where('course_id', $courseId);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('enrolled_at', 'desc')->paginate(20);
    }

    public function create(int $userId, int $courseId, array $data = []): Enrollment
    {
        DB::beginTransaction();

        try {
            // Cek apakah sudah pernah enroll
            $existing = $this->getUserEnrollment($userId, $courseId);
            if ($existing) {
                throw new \Exception('User already enrolled in this course');
            }

            $course = Course::findOrFail($courseId);

            // Hitung total lessons
            $totalLessons = $course->lessons()->where('is_published', true)->count();

            $enrollment = Enrollment::create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => 'active',
                'payment_status' => $course->is_free ? 'free' : 'pending',
                'enrolled_at' => now(),
                'total_lessons' => $totalLessons,
                'completed_lesson_ids' => [],
                ...$data
            ]);

            // Increment enrollment count di course
            $course->incrementEnrollmentCount();

            DB::commit();
            $this->clearCache($enrollment->id, $userId, $courseId);

            // Dispatch event
            event(new \App\Domains\Course\Events\EnrollmentCreated($enrollment));

            return $enrollment;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Enrollment creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(Enrollment $enrollment, array $data): bool
    {
        $updated = $enrollment->update($data);

        if ($updated) {
            $this->clearCache($enrollment->id, $enrollment->user_id, $enrollment->course_id);
        }

        return $updated;
    }

    public function delete(Enrollment $enrollment): bool
    {
        DB::beginTransaction();

        try {
            $userId = $enrollment->user_id;
            $courseId = $enrollment->course_id;

            // Hapus certificate jika ada
            if ($enrollment->certificate) {
                $enrollment->certificate->delete();
            }

            $deleted = $enrollment->delete();

            if ($deleted) {
                // Decrement enrollment count di course
                Course::where('id', $courseId)->decrement('enrollment_count');
            }

            DB::commit();
            $this->clearCache(null, $userId, $courseId);

            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function complete(Enrollment $enrollment): bool
    {
        if ($enrollment->status === 'completed') {
            return true;
        }

        DB::beginTransaction();

        try {
            $enrollment->update([
                'status' => 'completed',
                'completed_at' => now(),
                'progress_percentage' => 100,
            ]);

            DB::commit();
            $this->clearCache($enrollment->id, $enrollment->user_id, $enrollment->course_id);

            // Dispatch event
            event(new \App\Domains\Course\Events\CourseCompleted($enrollment));

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateProgress(Enrollment $enrollment, int $lessonId): void
    {
        $completedIds = $enrollment->completed_lesson_ids ?? [];

        if (!in_array($lessonId, $completedIds)) {
            $completedIds[] = $lessonId;

            $enrollment->completed_lesson_ids = $completedIds;
            $enrollment->completed_lessons = count($completedIds);
            $enrollment->progress_percentage = round(($enrollment->completed_lessons / max($enrollment->total_lessons, 1)) * 100);
            $enrollment->last_accessed_at = now();

            if ($enrollment->progress_percentage >= 100) {
                $enrollment->status = 'completed';
                $enrollment->completed_at = now();

                // Dispatch event
                event(new \App\Domains\Course\Events\CourseCompleted($enrollment));
            }

            $enrollment->save();

            $this->clearCache($enrollment->id, $enrollment->user_id, $enrollment->course_id);
        }
    }

    public function issueCertificate(Enrollment $enrollment): ?string
    {
        if (!$enrollment->canIssueCertificate()) {
            return null;
        }

        DB::beginTransaction();

        try {
            $certificate = Certificate::create([
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'enrollment_id' => $enrollment->id,
                'certificate_number' => Certificate::generateNumber(),
                'title' => $enrollment->course->title,
                'issued_at' => now(),
                'is_verified' => true,
                'verification_code' => Certificate::generateVerificationCode(),
                'metadata' => [
                    'user_name' => $enrollment->user->name,
                    'course_name' => $enrollment->course->title,
                    'instructor_name' => $enrollment->course->instructor->name,
                    'completed_at' => $enrollment->completed_at->format('Y-m-d'),
                    'grade' => $enrollment->final_grade,
                ],
            ]);

            $enrollment->update([
                'certificate_issued' => true,
                'certificate_issued_at' => now(),
                'certificate_number' => $certificate->certificate_number,
            ]);

            DB::commit();
            $this->clearCache($enrollment->id, $enrollment->user_id, $enrollment->course_id);

            // Dispatch event
            event(new \App\Domains\Course\Events\CertificateGenerated($certificate));

            return $certificate->certificate_number;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Certificate issuance failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getStats(int $courseId): array
    {
        return Cache::remember('enrollment.stats.course.' . $courseId, 1800, function () use ($courseId) {
            $total = Enrollment::where('course_id', $courseId)->count();
            $active = Enrollment::where('course_id', $courseId)->where('status', 'active')->count();
            $completed = Enrollment::where('course_id', $courseId)->where('status', 'completed')->count();
            $certified = Enrollment::where('course_id', $courseId)->where('certificate_issued', true)->count();

            return [
                'total' => $total,
                'active' => $active,
                'completed' => $completed,
                'certified' => $certified,
                'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 2) : 0,
                'certification_rate' => $total > 0 ? round(($certified / $total) * 100, 2) : 0,
            ];
        });
    }

    private function clearCache(?int $enrollmentId = null, ?int $userId = null, ?int $courseId = null): void
    {
        if ($enrollmentId) {
            Cache::forget('enrollment.' . $enrollmentId);
        }

        if ($userId && $courseId) {
            Cache::forget('enrollment.user.' . $userId . '.course.' . $courseId);
        }

        if ($courseId) {
            Cache::forget('enrollment.stats.course.' . $courseId);
        }
    }
}
