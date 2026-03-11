<?php

namespace App\Domains\Discussion\Events;

use App\Domains\Discussion\Models\Discussion;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewDiscussionPosted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Discussion $discussion
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('course.' . $this->discussion->course_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.discussion';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->discussion->id,
            'title' => $this->discussion->title,
            'user' => [
                'id' => $this->discussion->user->id,
                'name' => $this->discussion->user->name,
                'avatar' => $this->discussion->user->avatar_url,
            ],
            'created_at' => $this->discussion->created_at->diffForHumans(),
        ];
    }
}
