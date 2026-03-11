<?php

namespace App\Domains\Course\Repositories;

use App\Domains\Course\Models\Certificate;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Repositories\Contracts\CertificateRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CertificateRepository implements CertificateRepositoryInterface
{
    public function findById(int $id): ?Certificate
    {
        return Cache::remember('certificate.' . $id, 3600, function () use ($id) {
            return Certificate::with(['user', 'course', 'enrollment'])->find($id);
        });
    }

    public function findByNumber(string $number): ?Certificate
    {
        return Cache::remember('certificate.number.' . $number, 3600, function () use ($number) {
            return Certificate::with(['user', 'course'])
                ->where('certificate_number', $number)
                ->first();
        });
    }

    public function findByVerificationCode(string $code): ?Certificate
    {
        return Cache::remember('certificate.code.' . $code, 3600, function () use ($code) {
            return Certificate::with(['user', 'course'])
                ->where('verification_code', $code)
                ->first();
        });
    }

    public function getUserCertificates(int $userId): LengthAwarePaginator
    {
        return Certificate::with(['course'])
            ->where('user_id', $userId)
            ->orderBy('issued_at', 'desc')
            ->paginate(12);
    }

    public function getCourseCertificates(int $courseId): Collection
    {
        return Cache::remember('certificates.course.' . $courseId, 3600, function () use ($courseId) {
            return Certificate::with(['user'])
                ->where('course_id', $courseId)
                ->orderBy('issued_at', 'desc')
                ->get();
        });
    }

    public function create(int $enrollmentId, array $data = []): Certificate
    {
        DB::beginTransaction();

        try {
            $enrollment = Enrollment::with(['user', 'course'])->findOrFail($enrollmentId);

            if ($enrollment->certificate) {
                throw new \Exception('Certificate already exists for this enrollment');
            }

            $certificate = Certificate::create([
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'enrollment_id' => $enrollment->id,
                'certificate_number' => $data['certificate_number'] ?? Certificate::generateNumber(),
                'title' => $data['title'] ?? $enrollment->course->title,
                'issued_at' => $data['issued_at'] ?? now(),
                'expires_at' => $data['expires_at'] ?? null,
                'is_verified' => $data['is_verified'] ?? true,
                'verification_code' => $data['verification_code'] ?? Certificate::generateVerificationCode(),
                'metadata' => $data['metadata'] ?? [
                    'user_name' => $enrollment->user->name,
                    'course_name' => $enrollment->course->title,
                    'instructor_name' => $enrollment->course->instructor->name,
                    'completed_at' => $enrollment->completed_at->format('Y-m-d'),
                    'grade' => $enrollment->final_grade,
                ],
            ]);

            // Generate PDF
            $this->generatePdf($certificate);

            DB::commit();
            $this->clearCache($certificate->id);

            return $certificate;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Certificate $certificate, array $data): bool
    {
        $updated = $certificate->update($data);

        if ($updated) {
            $this->clearCache($certificate->id);
        }

        return $updated;
    }

    public function delete(Certificate $certificate): bool
    {
        $deleted = $certificate->delete();

        if ($deleted) {
            $this->clearCache($certificate->id);
        }

        return $deleted;
    }

    public function verify(string $code): bool
    {
        $certificate = $this->findByVerificationCode($code);

        if (!$certificate) {
            return false;
        }

        return $certificate->isValid();
    }

    private function generatePdf(Certificate $certificate): void
    {
        try {
            $pdf = Pdf::loadView('certificates.template', [
                'certificate' => $certificate,
                'user' => $certificate->user,
                'course' => $certificate->course,
                'metadata' => $certificate->metadata,
            ]);

            $filename = 'certificate-' . $certificate->certificate_number . '.pdf';
            $path = 'certificates/' . $filename;

            // Save to storage
            Storage::disk('public')->put($path, $pdf->output());

            // Update path
            $certificate->update(['pdf_path' => $path]);
        } catch (\Exception $e) {
            Log::error('PDF generation failed: ' . $e->getMessage());
            // Don't throw - PDF generation is not critical
        }
    }

    private function clearCache(?int $id = null): void
    {
        if ($id) {
            Cache::forget('certificate.' . $id);
        }

        // Hapus cache list jika ada
        Cache::forget('certificates.*');
    }
}
