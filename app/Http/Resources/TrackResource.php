<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon' => $this->icon,
            'color' => $this->color,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'courses_count' => $this->whenCounted('courses'),
            'users_count' => $this->whenCounted('users'),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
