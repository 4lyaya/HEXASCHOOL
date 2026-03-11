<?php

namespace App\Domains\Discussion\Events;

use App\Domains\Discussion\Models\DiscussionReply;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewReplyPosted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public DiscussionReply $reply
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('discussion.' . $this->reply->discussion_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.reply';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->reply->id,
            'discussion_id' => $this->reply->discussion_id,
            'content' => $this->reply->excerpt,
            'user' => [
                'id' => $this->reply->user->id,
                'name' => $this->reply->user->name,
                'avatar' => $this->reply->user->avatar_url,
                'is_instructor' => $this->reply->isByInstructor(),
            ],
            'created_at' => $this->reply->created_at->diffForHumans(),
        ];
    }
}
