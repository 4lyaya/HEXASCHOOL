<?php

namespace App\Notifications;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EnrollmentConfirmed extends Notification implements ShouldQueue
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
        return (new MailMessage)
            ->subject('Pendaftaran Course Berhasil - HEXASCHOOL')
            ->greeting('Halo ' . $this->enrollment->user->name . '!')
            ->line('Anda telah berhasil mendaftar di course:')
            ->line('**' . $this->enrollment->course->title . '**')
            ->line('Level: ' . ucfirst($this->enrollment->course->level))
            ->line('Total Lessons: ' . $this->enrollment->course->total_lessons)
            ->line('Selamat belajar!')
            ->action('Mulai Belajar', url('/student/courses/' . $this->enrollment->course->slug));
    }

    public function toArray($notifiable): array
    {
        return [
            'enrollment_id' => $this->enrollment->id,
            'course_id' => $this->enrollment->course_id,
            'course_title' => $this->enrollment->course->title,
            'message' => 'Anda berhasil mendaftar di course ' . $this->enrollment->course->title,
            'action_url' => '/student/courses/' . $this->enrollment->course->slug,
        ];
    }
}
