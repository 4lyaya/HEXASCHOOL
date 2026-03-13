<?php

namespace App\Notifications;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnrollment extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Enrollment $enrollment
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $student = $this->enrollment->user;
        $course = $this->enrollment->course;

        return (new MailMessage)
            ->subject('Ada Student Baru Mendaftar - ' . $course->title)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Student baru telah mendaftar ke course Anda:')
            ->line('**Course:** ' . $course->title)
            ->line('**Student:** ' . $student->name)
            ->line('**Email:** ' . $student->email)
            ->line('**Sekolah:** ' . ($student->school_name ?? '-'))
            ->action('Lihat Detail', url('/instructor/courses/' . $course->id))
            ->line('Terima kasih telah menjadi instruktur di HEXASCHOOL!');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'new_enrollment',
            'enrollment_id' => $this->enrollment->id,
            'course_id' => $this->enrollment->course_id,
            'course_title' => $this->enrollment->course->title,
            'user_id' => $this->enrollment->user_id,
            'user_name' => $this->enrollment->user->name,
            'message' => 'Student baru mendaftar: ' . $this->enrollment->user->name,
            'action_url' => '/instructor/courses/' . $this->enrollment->course_id,
        ];
    }
}
