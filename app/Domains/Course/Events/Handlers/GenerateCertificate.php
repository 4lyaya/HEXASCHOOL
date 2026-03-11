<?php

namespace App\Domains\Course\Events\Handlers;

use App\Domains\Course\Events\CourseCompleted;
use App\Domains\Course\Services\CertificateService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class GenerateCertificate implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private CertificateService $certificateService
    ) {}

    public function handle(CourseCompleted $event): void
    {
        // Auto-generate certificate when course is completed
        $this->certificateService->generateForEnrollment($event->enrollment);
    }
}
