<?php

namespace App\Notifications;

use App\Domains\Discussion\Models\DiscussionReply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewDiscussionReply extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected DiscussionReply $reply
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $discussion = $this->reply->discussion;
        $user = $this->reply->user;

        return (new MailMessage)
            ->subject('Balasan Baru di Diskusi - HEXASCHOOL')
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line($user->name . ' telah membalas diskusi:')
            ->line('**' . $discussion->title . '**')
            ->line('"' . $this->reply->excerpt . '"')
            ->action('Lihat Balasan', url('/discussions/' . $discussion->id . '#reply-' . $this->reply->id));
    }

    public function toArray($notifiable): array
    {
        return [
            'discussion_id' => $this->reply->discussion_id,
            'discussion_title' => $this->reply->discussion->title,
            'reply_id' => $this->reply->id,
            'reply_excerpt' => $this->reply->excerpt,
            'user_id' => $this->reply->user_id,
            'user_name' => $this->reply->user->name,
            'message' => $this->reply->user->name . ' membalas diskusi ' . $this->reply->discussion->title,
            'action_url' => '/discussions/' . $this->reply->discussion_id . '#reply-' . $this->reply->id,
        ];
    }
}
