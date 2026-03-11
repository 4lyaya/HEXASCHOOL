<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'course_id' => $this->course_id,
            'course' => new CourseResource($this->whenLoaded('course')),
            'enrollment_id' => $this->enrollment_id,
            'certificate_number' => $this->certificate_number,
            'verification_code' => $this->when($request->user()?->id === $this->user_id, $this->verification_code),
            'title' => $this->title,
            'file_path' => $this->file_path,
            'pdf_url' => $this->certificate_url,
            'issued_at' => $this->issued_at->toISOString(),
            'expires_at' => $this->expires_at?->toISOString(),
            'is_verified' => $this->is_verified,
            'is_valid' => $this->isValid(),
            'is_expired' => $this->isExpired(),
            'metadata' => $this->metadata,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
