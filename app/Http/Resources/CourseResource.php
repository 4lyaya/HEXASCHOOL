<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'track_id' => $this->track_id,
            'track' => new TrackResource($this->whenLoaded('track')),
            'instructor_id' => $this->instructor_id,
            'instructor' => new UserResource($this->whenLoaded('instructor')),
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'thumbnail' => $this->thumbnail_url,
            'cover_image' => $this->cover_url,
            'level' => $this->level,
            'level_badge' => get_course_level_badge($this->level),
            'duration_minutes' => $this->duration_minutes,
            'formatted_duration' => $this->formatted_duration,
            'total_lessons' => $this->total_lessons,
            'price' => $this->price,
            'is_free' => $this->is_free,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at?->toISOString(),
            'enrollment_count' => $this->enrollment_count,
            'average_rating' => $this->average_rating,
            'is_featured' => $this->is_featured,
            'learning_objectives' => $this->learning_objectives,
            'prerequisites' => $this->prerequisites,
            'tags' => $this->tags,
            'sections' => CourseSectionResource::collection($this->whenLoaded('sections')),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
