<?php

namespace App\Notifications;

use App\Domains\User\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountActivated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected User $user
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Akun Anda Telah Diaktifkan - HEXASCHOOL')
            ->greeting('Halo ' . $this->user->name . '!')
            ->line('Akun Anda telah berhasil diaktifkan.')
            ->line('Anda sekarang dapat mengakses semua fitur di platform kami.')
            ->action('Login Sekarang', url('/login'))
            ->line('Terima kasih telah bergabung dengan HEXASCHOOL!');
    }

    public function toArray($notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'message' => 'Akun Anda telah diaktifkan',
            'action_url' => '/login',
        ];
    }
}
