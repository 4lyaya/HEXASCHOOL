<?php

namespace App\Domains\Course\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasSlug;

class Lesson extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'course_id',
        'section_id',
        'title',
        'slug',
        'description',
        'content',
        'type',
        'video_url',
        'video_provider',
        'video_id',
        'duration_minutes',
        'sort_order',
        'is_free',
        'is_published',
        'attachments',
        'resources',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'is_published' => 'boolean',
        'duration_minutes' => 'integer',
        'sort_order' => 'integer',
        'attachments' => 'array',
        'resources' => 'array',
    ];

    /**
     * Get the course that owns the lesson.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the section that owns the lesson.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }

    /**
     * Get the quiz attempts for the lesson.
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Scope a query to only published lessons.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query by type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Check if lesson is quiz.
     */
    public function isQuiz(): bool
    {
        return $this->type === 'quiz';
    }

    /**
     * Check if lesson is video.
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    /**
     * Check if lesson is text.
     */
    public function isText(): bool
    {
        return $this->type === 'text';
    }

    /**
     * Check if lesson is free.
     */
    public function isFree(): bool
    {
        return $this->is_free || $this->course->is_free;
    }

    /**
     * Get video embed URL.
     */
    public function getVideoEmbedUrlAttribute(): ?string
    {
        if (!$this->video_url) {
            return null;
        }

        switch ($this->video_provider) {
            case 'youtube':
                return "https://www.youtube.com/embed/{$this->video_id}";
            case 'vimeo':
                return "https://player.vimeo.com/video/{$this->video_id}";
            default:
                return $this->video_url;
        }
    }

    /**
     * Get next lesson in course.
     */
    public function getNextLesson(): ?Lesson
    {
        return Lesson::where('course_id', $this->course_id)
            ->where('sort_order', '>', $this->sort_order)
            ->orderBy('sort_order')
            ->first();
    }

    /**
     * Get previous lesson in course.
     */
    public function getPreviousLesson(): ?Lesson
    {
        return Lesson::where('course_id', $this->course_id)
            ->where('sort_order', '<', $this->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();
    }
}
