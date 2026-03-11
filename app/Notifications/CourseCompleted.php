<?php

namespace App\Notifications;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Enrollment $enrollment,
        protected string $context = 'student'
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        if ($this->context === 'instructor') {
            return $this->toInstructorMail();
        }

        return $this->toStudentMail();
    }

    protected function toStudentMail(): MailMessage
    {
        return (new MailMessage)
            ->subject('Selamat! Anda Telah Menyelesaikan Course - HEXASCHOOL')
            ->greeting('Selamat ' . $this->enrollment->user->name . '!')
            ->line('Anda telah berhasil menyelesaikan course:')
            ->line('**' . $this->enrollment->course->title . '**')
            ->line('Sertifikat akan segera diterbitkan untuk Anda.')
            ->action('Lihat Progress', url('/student/progress'))
            ->line('Terus belajar dan raih prestasi berikutnya!');
    }

    protected function toInstructorMail(): MailMessage
    {
        return (new MailMessage)
            ->subject('Course Telah Diselesaikan oleh Student - HEXASCHOOL')
            ->greeting('Halo ' . $this->enrollment->course->instructor->name)
            ->line('Salah satu student Anda telah menyelesaikan course:')
            ->line('**' . $this->enrollment->course->title . '**')
            ->line('Student: ' . $this->enrollment->user->name)
            ->line('Progress: 100%')
            ->action('Lihat Detail', url('/instructor/courses/' . $this->enrollment->course->id));
    }

    public function toArray($notifiable): array
    {
        return [
            'enrollment_id' => $this->enrollment->id,
            'course_id' => $this->enrollment->course_id,
            'course_title' => $this->enrollment->course->title,
            'user_id' => $this->enrollment->user_id,
            'user_name' => $this->enrollment->user->name,
            'context' => $this->context,
            'message' => $this->context === 'instructor'
                ? 'Student ' . $this->enrollment->user->name . ' menyelesaikan course ' . $this->enrollment->course->title
                : 'Selamat! Anda menyelesaikan course ' . $this->enrollment->course->title,
        ];
    }
}
