<?php

namespace App\Jobs;

use App\Domains\Course\Models\Enrollment;
use App\Domains\Course\Events\CourseCompleted;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessCourseCompletion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Enrollment $enrollment
    ) {}

    public function handle(): void
    {
        // Update stats
        $this->enrollment->user->increment('completed_courses');

        // Generate certificate
        GenerateCertificateJob::dispatch($this->enrollment);

        // Send notifications
        event(new CourseCompleted($this->enrollment));
    }
}
