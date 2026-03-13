<?php

namespace App\Notifications;

use App\Domains\Course\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseReminder extends Notification implements ShouldQueue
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
        $course = $this->enrollment->course;
        $progress = $this->enrollment->progress_percentage;

        return (new MailMessage)
            ->subject('Lanjutkan Belajar - ' . $course->title)
            ->greeting('Halo ' . $notifiable->name . '!')
            ->line('Kami lihat Anda sudah mulai belajar course:')
            ->line('**' . $course->title . '**')
            ->line("Progress Anda saat ini: **{$progress}%**")
            ->line('Jangan berhenti di tengah jalan! Lanjutkan belajar dan raih sertifikatmu.')
            ->action('Lanjutkan Belajar', url('/student/courses/' . $course->slug))
            ->line('Tetap semangat belajar! 🚀');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'course_reminder',
            'enrollment_id' => $this->enrollment->id,
            'course_id' => $this->enrollment->course_id,
            'course_title' => $this->enrollment->course->title,
            'progress' => $this->enrollment->progress_percentage,
            'message' => 'Lanjutkan belajar ' . $this->enrollment->course->title,
            'action_url' => '/student/courses/' . $this->enrollment->course->slug,
        ];
    }
}
