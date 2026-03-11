<?php

namespace App\Domains\Course\Services;

use App\Domains\Course\Models\Certificate;
use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Repositories\Contracts\CertificateRepositoryInterface;
use App\Domains\User\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    public function __construct(
        private CertificateRepositoryInterface $certificateRepository
    ) {}

    /**
     * Get certificate by ID
     */
    public function getCertificate(int $id): ?Certificate
    {
        return $this->certificateRepository->findById($id);
    }

    /**
     * Get certificate by number
     */
    public function getByNumber(string $number): ?Certificate
    {
        return $this->certificateRepository->findByNumber($number);
    }

    /**
     * Verify certificate by code
     */
    public function verifyCertificate(string $code): bool
    {
        return $this->certificateRepository->verify($code);
    }

    /**
     * Get user certificates
     */
    public function getUserCertificates(User $user): LengthAwarePaginator
    {
        return $this->certificateRepository->getUserCertificates($user->id);
    }

    /**
     * Get course certificates
     */
    public function getCourseCertificates(int $courseId)
    {
        return $this->certificateRepository->getCourseCertificates($courseId);
    }

    /**
     * Generate certificate for enrollment
     */
    public function generateForEnrollment(Enrollment $enrollment): ?string
    {
        if (!$enrollment->canIssueCertificate()) {
            return null;
        }

        return $this->certificateRepository->create($enrollment->id);
    }

    /**
     * Generate PDF for certificate
     */
    public function generatePdf(Certificate $certificate): string
    {
        $pdf = Pdf::loadView('certificates.template', [
            'certificate' => $certificate,
            'user' => $certificate->user,
            'course' => $certificate->course,
            'metadata' => $certificate->metadata,
        ]);

        $filename = 'certificate-' . $certificate->certificate_number . '.pdf';
        $path = 'certificates/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    /**
     * Download certificate
     */
    public function download(Certificate $certificate)
    {
        if (!$certificate->pdf_path) {
            $certificate->update([
                'pdf_path' => $this->generatePdf($certificate)
            ]);
        }

        return Storage::disk('public')->download($certificate->pdf_path);
    }

    /**
     * Get certificate verification data
     */
    public function getVerificationData(string $code): ?array
    {
        $certificate = $this->certificateRepository->findByVerificationCode($code);

        if (!$certificate) {
            return null;
        }

        return [
            'is_valid' => $certificate->isValid(),
            'certificate_number' => $certificate->certificate_number,
            'recipient_name' => $certificate->user->name,
            'course_name' => $certificate->course->title,
            'issue_date' => $certificate->issued_at->format('F d, Y'),
            'expiry_date' => $certificate->expires_at?->format('F d, Y'),
            'is_expired' => $certificate->isExpired(),
            'metadata' => $certificate->metadata,
        ];
    }

    /**
     * Revoke certificate
     */
    public function revokeCertificate(Certificate $certificate): bool
    {
        return $this->certificateRepository->update($certificate, [
            'is_verified' => false,
        ]);
    }

    /**
     * Get certificate statistics
     */
    public function getStats(): array
    {
        $total = Certificate::count();
        $today = Certificate::whereDate('created_at', today())->count();
        $thisWeek = Certificate::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $thisMonth = Certificate::whereMonth('created_at', now()->month)->count();

        $topCourses = Certificate::select('course_id')
            ->with('course')
            ->selectRaw('count(*) as total')
            ->groupBy('course_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($item) => [
                'course_name' => $item->course->title,
                'total' => $item->total,
            ]);

        return [
            'total' => $total,
            'today' => $today,
            'this_week' => $thisWeek,
            'this_month' => $thisMonth,
            'top_courses' => $topCourses,
        ];
    }
}
