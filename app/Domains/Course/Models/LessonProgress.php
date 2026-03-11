<?php

namespace App\Domains\Course\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonProgress extends Model
{
    use HasFactory;

    protected $table = 'lesson_progress';

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'enrollment_id',
        'status',
        'progress_percentage',
        'last_position_seconds',
        'video_current_time',
        'completed_at',
        'quiz_attempts',
        'quiz_score',
        'quiz_passed',
        'notes',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'quiz_passed' => 'boolean',
        'quiz_attempts' => 'integer',
        'quiz_score' => 'decimal:2',
        'progress_percentage' => 'integer',
        'last_position_seconds' => 'integer',
        'video_current_time' => 'integer',
        'notes' => 'array',
    ];

    /**
     * Get the user that owns the progress.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that owns the progress.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson that owns the progress.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the enrollment that owns the progress.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Scope a query to only completed lessons.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope a query to only in-progress lessons.
     */
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    /**
     * Mark as started.
     */
    public function markAsStarted(): void
    {
        if ($this->status === 'not_started') {
            $this->update(['status' => 'in_progress']);
        }
    }

    /**
     * Mark as completed.
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        // Update enrollment progress
        if ($this->enrollment) {
            $this->enrollment->updateProgress($this->lesson_id);
        }
    }

    /**
     * Update video progress.
     */
    public function updateVideoProgress(int $currentTime, int $duration): void
    {
        $this->video_current_time = $currentTime;

        if ($duration > 0) {
            $percentage = round(($currentTime / $duration) * 100);
            $this->progress_percentage = min($percentage, 99); // 100% only when completed

            if ($percentage >= 90) {
                $this->status = 'almost_completed';
            } elseif ($percentage > 0) {
                $this->status = 'in_progress';
            }
        }

        $this->save();

        // Auto-complete if watched 90%
        if ($this->progress_percentage >= 90 && $this->status !== 'completed') {
            $this->markAsCompleted();
        }
    }

    /**
     * Update quiz progress.
     */
    public function updateQuizProgress(int $score, bool $passed): void
    {
        $attempts = ($this->quiz_attempts ?? 0) + 1;

        $this->update([
            'quiz_attempts' => $attempts,
            'quiz_score' => $score,
            'quiz_passed' => $passed,
            'progress_percentage' => $passed ? 100 : $score,
            'status' => $passed ? 'completed' : 'in_progress',
        ]);

        if ($passed) {
            $this->markAsCompleted();
        }
    }
}
