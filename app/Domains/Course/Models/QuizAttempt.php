<?php

namespace App\Domains\Course\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'enrollment_id',
        'attempt_number',
        'questions',
        'answers',
        'correct_answers',
        'total_questions',
        'correct_count',
        'incorrect_count',
        'score',
        'passed',
        'time_taken_seconds',
        'started_at',
        'completed_at',
        'feedback',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'passed' => 'boolean',
        'score' => 'decimal:2',
        'questions' => 'array',
        'answers' => 'array',
        'correct_answers' => 'array',
        'feedback' => 'array',
    ];

    /**
     * Get the user that owns the attempt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that owns the attempt.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson that owns the attempt.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the enrollment that owns the attempt.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Scope a query to only passed attempts.
     */
    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }

    /**
     * Calculate score.
     */
    public function calculateScore(): void
    {
        $correct = 0;
        $total = count($this->answers ?? []);

        foreach ($this->answers as $index => $answer) {
            if (isset($this->correct_answers[$index]) && $answer == $this->correct_answers[$index]) {
                $correct++;
            }
        }

        $this->correct_count = $correct;
        $this->incorrect_count = $total - $correct;
        $this->score = $total > 0 ? round(($correct / $total) * 100, 2) : 0;
        $this->passed = $this->score >= 70; // Passing grade 70%
    }

    /**
     * Complete the attempt.
     */
    public function complete(): void
    {
        $this->calculateScore();
        $this->completed_at = now();
        $this->save();

        // Update quiz scores in enrollment
        if ($this->enrollment) {
            $scores = $this->enrollment->quiz_scores ?? [];
            $scores[$this->lesson_id] = [
                'score' => $this->score,
                'passed' => $this->passed,
                'attempt' => $this->attempt_number,
                'completed_at' => $this->completed_at,
            ];
            $this->enrollment->update(['quiz_scores' => $scores]);
        }
    }

    /**
     * Get time taken in minutes.
     */
    public function getTimeTakenMinutesAttribute(): string
    {
        if (!$this->time_taken_seconds) {
            return '-';
        }

        $minutes = floor($this->time_taken_seconds / 60);
        $seconds = $this->time_taken_seconds % 60;

        return "{$minutes}:{$seconds}";
    }
}
