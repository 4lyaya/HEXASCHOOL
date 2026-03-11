<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'username' => $this->username,
            'avatar' => $this->avatar_url,
            'initials' => $this->initials,
            'bio' => $this->bio,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'school_name' => $this->school_name,
            'gender' => $this->gender,
            'track_id' => $this->track_id,
            'track' => new TrackResource($this->whenLoaded('track')),
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
            'is_active' => $this->is_active,
            'is_verified' => $this->hasVerifiedEmail(),
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'last_login_at' => $this->last_login_at?->toISOString(),
            'last_login_ip' => $this->when($request->user()?->isAdmin(), $this->last_login_ip),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'stats' => $this->when($request->routeIs('*.show'), [
                'total_courses' => $this->enrollments()->count(),
                'completed_courses' => $this->enrollments()->where('status', 'completed')->count(),
                'in_progress_courses' => $this->enrollments()->where('status', 'active')->count(),
                'certificates_earned' => $this->certificates()->count(),
                'total_discussions' => $this->discussions()->count(),
                'total_replies' => $this->replies()->count(),
            ]),
        ];
    }
}
