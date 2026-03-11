<?php

namespace App\Notifications;

use App\Domains\User\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeStudent extends Notification implements ShouldQueue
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
            ->subject('Selamat Datang di HEXASCHOOL! 🚀')
            ->greeting('Halo ' . $this->user->name . '!')
            ->line('Selamat datang di HEXASCHOOL, platform belajar coding untuk masa depanmu.')
            ->line('Kami sangat senang Anda bergabung dengan komunitas kami.')
            ->line('Untuk memulai, Anda dapat:')
            ->line('1. **Lengkapi profil Anda** - Agar kami bisa merekomendasikan course yang tepat')
            ->line('2. **Pilih jalur karir** - Web, Mobile, atau Game Developer')
            ->line('3. **Mulai belajar** - Akses course gratis dan premium')
            ->action('Lengkapi Profil', url('/profile/edit'))
            ->line('Jika ada pertanyaan, jangan ragu untuk menghubungi kami.')
            ->line('Selamat belajar!');
    }

    public function toArray($notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'user_name' => $this->user->name,
            'message' => 'Selamat datang di HEXASCHOOL, ' . $this->user->name . '!',
            'action_url' => '/profile/edit',
        ];
    }
}
