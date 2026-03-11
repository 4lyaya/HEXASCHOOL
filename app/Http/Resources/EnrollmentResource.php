<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'course_id' => $this->course_id,
            'course' => new CourseResource($this->whenLoaded('course')),
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'enrolled_at' => $this->enrolled_at->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'expires_at' => $this->expires_at?->toISOString(),
            'progress_percentage' => $this->progress_percentage,
            'completed_lessons' => $this->completed_lessons,
            'total_lessons' => $this->total_lessons,
            'last_accessed_at' => $this->last_accessed_at?->toISOString(),
            'final_grade' => $this->final_grade,
            'certificate_issued' => $this->certificate_issued,
            'certificate_issued_at' => $this->certificate_issued_at?->toISOString(),
            'certificate_number' => $this->certificate_number,
            'certificate' => new CertificateResource($this->whenLoaded('certificate')),
            'progress' => [
                'completed_lesson_ids' => $this->completed_lesson_ids,
                'quiz_scores' => $this->quiz_scores,
            ],
        ];
    }
}
