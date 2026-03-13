<?php

namespace App\Notifications;

use App\Domains\Role\Models\Role;
use App\Domains\User\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserRoleChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected ?Role $oldRole,
        protected Role $newRole,
        protected int $changedBy,
        protected ?User $targetUser = null
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Perubahan Role Akun - HEXASCHOOL')
            ->greeting('Halo ' . $notifiable->name . '!');

        if ($this->targetUser && $this->targetUser->id !== $notifiable->id) {
            // Notifikasi untuk admin tentang perubahan role user lain
            $mail->line('Perubahan role telah dilakukan pada akun:')
                ->line('**User:** ' . $this->targetUser->name . ' (' . $this->targetUser->email . ')');
        }

        $mail->line('Role ' . ($this->oldRole ? 'berubah dari **' . $this->oldRole->name . '** menjadi ' : 'baru: ') . '**' . $this->newRole->name . '**');

        $changedBy = User::find($this->changedBy);
        if ($changedBy) {
            $mail->line('Diubah oleh: ' . $changedBy->name);
        }

        $mail->line('Waktu: ' . now()->format('d M Y H:i:s'))
            ->line('Jika Anda tidak merasa melakukan perubahan ini, segera hubungi administrator.')
            ->action('Hubungi Admin', url('/contact'));

        return $mail;
    }

    public function toArray($notifiable): array
    {
        $data = [
            'type' => 'role_changed',
            'old_role' => $this->oldRole?->name,
            'new_role' => $this->newRole->name,
            'changed_by' => $this->changedBy,
            'changed_at' => now(),
        ];

        if ($this->targetUser && $this->targetUser->id !== $notifiable->id) {
            $data['target_user_id'] = $this->targetUser->id;
            $data['target_user_name'] = $this->targetUser->name;
            $data['message'] = 'Role ' . $this->targetUser->name . ' diubah menjadi ' . $this->newRole->name;
        } else {
            $data['message'] = 'Role akun Anda diubah menjadi ' . $this->newRole->name;
        }

        return $data;
    }
}
