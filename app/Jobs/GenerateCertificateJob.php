<?php

namespace App\Jobs;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Services\CertificateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateCertificateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Enrollment $enrollment
    ) {}

    public function handle(CertificateService $certificateService): void
    {
        try {
            $certificateNumber = $certificateService->generateForEnrollment($this->enrollment);

            Log::info('Certificate generated', [
                'enrollment_id' => $this->enrollment->id,
                'user_id' => $this->enrollment->user_id,
                'course_id' => $this->enrollment->course_id,
                'certificate_number' => $certificateNumber
            ]);
        } catch (\Exception $e) {
            Log::error('Certificate generation failed', [
                'enrollment_id' => $this->enrollment->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }
}
