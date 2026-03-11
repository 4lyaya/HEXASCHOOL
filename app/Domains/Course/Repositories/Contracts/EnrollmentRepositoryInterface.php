<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface EnrollmentRepositoryInterface
{
    public function findById(int $id): ?Enrollment;
    public function getUserEnrollment(int $userId, int $courseId): ?Enrollment;
    public function getUserEnrollments(int $userId, string $status = null): LengthAwarePaginator;
    public function getCourseEnrollments(int $courseId, string $status = null): LengthAwarePaginator;
    public function create(int $userId, int $courseId, array $data = []): Enrollment;
    public function update(Enrollment $enrollment, array $data): bool;
    public function delete(Enrollment $enrollment): bool;
    public function complete(Enrollment $enrollment): bool;
    public function updateProgress(Enrollment $enrollment, int $lessonId): void;
    public function issueCertificate(Enrollment $enrollment): ?string;
    public function getStats(int $courseId): array;
}
