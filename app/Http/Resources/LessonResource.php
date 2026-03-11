<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userProgress = null;
        if ($request->user() && $this->course->isUserEnrolled($request->user()->id)) {
            $enrollment = $this->course->getUserEnrollment($request->user()->id);
            if ($enrollment) {
                $userProgress = $enrollment->isLessonCompleted($this->id);
            }
        }

        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'section_id' => $this->section_id,
            'section' => new CourseSectionResource($this->whenLoaded('section')),
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->when($this->type !== 'video', $this->content),
            'type' => $this->type,
            'video_url' => $this->when($this->type === 'video', $this->video_url),
            'video_embed_url' => $this->when($this->type === 'video', $this->video_embed_url),
            'video_provider' => $this->when($this->type === 'video', $this->video_provider),
            'video_id' => $this->when($this->type === 'video', $this->video_id),
            'duration_minutes' => $this->duration_minutes,
            'formatted_duration' => format_duration($this->duration_minutes),
            'sort_order' => $this->sort_order,
            'is_free' => $this->is_free || $this->course->is_free,
            'is_published' => $this->is_published,
            'attachments' => $this->attachments,
            'resources' => $this->resources,
            'is_completed' => $userProgress,
            'next_lesson' => $this->when($userProgress !== null, function () {
                $next = $this->getNextLesson();
                return $next ? [
                    'id' => $next->id,
                    'title' => $next->title,
                    'slug' => $next->slug,
                ] : null;
            }),
            'previous_lesson' => $this->when($userProgress !== null, function () {
                $prev = $this->getPreviousLesson();
                return $prev ? [
                    'id' => $prev->id,
                    'title' => $prev->title,
                    'slug' => $prev->slug,
                ] : null;
            }),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
