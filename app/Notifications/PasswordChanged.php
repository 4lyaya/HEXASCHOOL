<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected string $ip,
        protected string $userAgent
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Password Berhasil Diubah - HEXASCHOOL')
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Password akun Anda telah berhasil diubah.')
            ->line('Detail aktivitas:')
            ->line('- IP Address: ' . $this->ip)
            ->line('- Browser: ' . $this->userAgent)
            ->line('- Waktu: ' . now()->format('d M Y H:i:s'))
            ->line('Jika ini bukan Anda, segera hubungi administrator.')
            ->action('Hubungi Admin', url('/contact'));
    }

    public function toArray($notifiable): array
    {
        return [
            'ip' => $this->ip,
            'user_agent' => $this->userAgent,
            'changed_at' => now(),
            'message' => 'Password akun Anda telah diubah',
        ];
    }
}
