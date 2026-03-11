<?php

namespace App\Notifications;

use App\Domains\Course\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateIssued extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Certificate $certificate
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Sertifikat Telah Diterbitkan - HEXASCHOOL')
            ->greeting('Selamat ' . $this->certificate->user->name . '!')
            ->line('Anda telah berhasil menyelesaikan course:')
            ->line('**' . $this->certificate->course->title . '**')
            ->line('Nomor Sertifikat: ' . $this->certificate->certificate_number)
            ->action('Lihat Sertifikat', url('/student/certificates/' . $this->certificate->id))
            ->line('Terima kasih telah belajar bersama HEXASCHOOL!');
    }

    public function toArray($notifiable): array
    {
        return [
            'certificate_id' => $this->certificate->id,
            'certificate_number' => $this->certificate->certificate_number,
            'course_title' => $this->certificate->course->title,
            'message' => 'Sertifikat untuk course ' . $this->certificate->course->title . ' telah diterbitkan',
            'action_url' => '/student/certificates/' . $this->certificate->id,
        ];
    }
}
