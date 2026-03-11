<?php

namespace App\Domains\Course\Repositories\Contracts;

use App\Domains\Course\Models\Certificate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CertificateRepositoryInterface
{
    public function findById(int $id): ?Certificate;
    public function findByNumber(string $number): ?Certificate;
    public function findByVerificationCode(string $code): ?Certificate;
    public function getUserCertificates(int $userId): LengthAwarePaginator;
    public function getCourseCertificates(int $courseId): Collection;
    public function create(int $enrollmentId, array $data = []): Certificate;
    public function update(Certificate $certificate, array $data): bool;
    public function delete(Certificate $certificate): bool;
    public function verify(string $code): bool;
}
