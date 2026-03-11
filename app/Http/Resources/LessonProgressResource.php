<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'course_id' => $this->course_id,
            'lesson_id' => $this->lesson_id,
            'enrollment_id' => $this->enrollment_id,
            'status' => $this->status,
            'progress_percentage' => $this->progress_percentage,
            'last_position_seconds' => $this->last_position_seconds,
            'video_current_time' => $this->video_current_time,
            'quiz_attempts' => $this->quiz_attempts,
            'quiz_score' => $this->quiz_score,
            'quiz_passed' => $this->quiz_passed,
            'completed_at' => $this->completed_at?->toISOString(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'lesson' => new LessonResource($this->whenLoaded('lesson')),
            'course' => new CourseResource($this->whenLoaded('course')),
        ];
    }
}
