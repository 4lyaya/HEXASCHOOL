<?php

namespace App\Domains\Course\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'payment_status',
        'enrolled_at',
        'completed_at',
        'expires_at',
        'progress_percentage',
        'completed_lessons',
        'total_lessons',
        'last_accessed_at',
        'completed_lesson_ids',
        'quiz_scores',
        'final_grade',
        'certificate_issued',
        'certificate_issued_at',
        'certificate_number',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
        'last_accessed_at' => 'datetime',
        'certificate_issued_at' => 'datetime',
        'progress_percentage' => 'integer',
        'completed_lessons' => 'integer',
        'total_lessons' => 'integer',
        'final_grade' => 'decimal:2',
        'certificate_issued' => 'boolean',
        'completed_lesson_ids' => 'array',
        'quiz_scores' => 'array',
    ];

    /**
     * Get the user that owns the enrollment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that owns the enrollment.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the certificate for the enrollment.
     */
    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    /**
     * Get the quiz attempts for the enrollment.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Scope a query to only active enrollments.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only completed enrollments.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Check if enrollment is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if enrollment is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if certificate can be issued.
     */
    public function canIssueCertificate(): bool
    {
        return $this->isCompleted() && !$this->certificate_issued;
    }

    /**
     * Mark as completed.
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'progress_percentage' => 100,
        ]);
    }

    /**
     * Update progress.
     */
    public function updateProgress(int $completedLessonId): void
    {
        $completedIds = $this->completed_lesson_ids ?? [];

        if (!in_array($completedLessonId, $completedIds)) {
            $completedIds[] = $completedLessonId;
            $this->completed_lessons = count($completedIds);
            $this->progress_percentage = round(($this->completed_lessons / max($this->total_lessons, 1)) * 100);
            $this->completed_lesson_ids = $completedIds;
            $this->last_accessed_at = now();

            if ($this->progress_percentage >= 100) {
                $this->markAsCompleted();
            }

            $this->save();
        }
    }

    /**
     * Check if lesson is completed.
     */
    public function isLessonCompleted(int $lessonId): bool
    {
        $completedIds = $this->completed_lesson_ids ?? [];
        return in_array($lessonId, $completedIds);
    }
}
