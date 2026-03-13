<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProfileUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected array $oldData,
        protected array $newData
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $changes = $this->getChangedFields();

        return (new MailMessage)
            ->subject('Profil Berhasil Diperbarui - HEXASCHOOL')
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Profil Anda telah berhasil diperbarui.')
            ->line('Perubahan yang dilakukan:')
            ->line($changes)
            ->action('Lihat Profil', url('/profile'))
            ->line('Jika ini bukan Anda, segera hubungi administrator.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'profile_updated',
            'message' => 'Profil Anda telah diperbarui',
            'changes' => $this->getChangedFields(),
            'action_url' => '/profile',
        ];
    }

    private function getChangedFields(): string
    {
        $changed = [];
        $fields = [
            'name' => 'Nama',
            'email' => 'Email',
            'username' => 'Username',
            'phone' => 'No. Telepon',
            'bio' => 'Bio',
            'school_name' => 'Sekolah',
            'avatar' => 'Foto Profil',
        ];

        foreach ($fields as $key => $label) {
            if (isset($this->newData[$key]) && $this->oldData[$key] != $this->newData[$key]) {
                $changed[] = "- {$label} diperbarui";
            }
        }

        return empty($changed) ? 'Tidak ada perubahan signifikan' : implode("\n", $changed);
    }
}
