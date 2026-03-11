<?php

namespace App\Domains\Course\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quizzes';

    protected $fillable = [
        'course_id',
        'lesson_id',
        'title',
        'description',
        'instructions',
        'time_limit_minutes',
        'passing_score',
        'max_attempts',
        'questions',
        'is_published',
        'shuffle_questions',
        'shuffle_answers',
        'show_correct_answers',
        'show_explanation',
        'randomize_order',
        'difficulty',
    ];

    protected $casts = [
        'questions' => 'array',
        'is_published' => 'boolean',
        'shuffle_questions' => 'boolean',
        'shuffle_answers' => 'boolean',
        'show_correct_answers' => 'boolean',
        'show_explanation' => 'boolean',
        'randomize_order' => 'boolean',
        'time_limit_minutes' => 'integer',
        'passing_score' => 'integer',
        'max_attempts' => 'integer',
    ];

    /**
     * Get the course that owns the quiz.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson that owns the quiz.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the attempts for the quiz.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Scope a query to only published quizzes.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Get total questions count.
     */
    public function getTotalQuestionsAttribute(): int
    {
        return count($this->questions ?? []);
    }

    /**
     * Get formatted time limit.
     */
    public function getFormattedTimeLimitAttribute(): string
    {
        if (!$this->time_limit_minutes) {
            return 'No limit';
        }

        $hours = floor($this->time_limit_minutes / 60);
        $minutes = $this->time_limit_minutes % 60;

        if ($hours > 0) {
            return "{$hours} hour" . ($hours > 1 ? 's' : '') .
                ($minutes > 0 ? " {$minutes} min" : '');
        }

        return "{$minutes} minute" . ($minutes > 1 ? 's' : '');
    }

    /**
     * Check if user can attempt quiz.
     */
    public function canAttempt(int $userId): bool
    {
        $attemptCount = $this->attempts()
            ->where('user_id', $userId)
            ->count();

        return $this->max_attempts === 0 || $attemptCount < $this->max_attempts;
    }

    /**
     * Get user's best attempt.
     */
    public function getBestAttempt(int $userId): ?QuizAttempt
    {
        return $this->attempts()
            ->where('user_id', $userId)
            ->orderBy('score', 'desc')
            ->first();
    }

    /**
     * Get user's latest attempt.
     */
    public function getLatestAttempt(int $userId): ?QuizAttempt
    {
        return $this->attempts()
            ->where('user_id', $userId)
            ->latest()
            ->first();
    }

    /**
     * Check if user has passed quiz.
     */
    public function hasPassed(int $userId): bool
    {
        return $this->attempts()
            ->where('user_id', $userId)
            ->where('passed', true)
            ->exists();
    }
}
