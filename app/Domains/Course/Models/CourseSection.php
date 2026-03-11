<?php

namespace App\Domains\Course\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSection extends Model
{
    use HasFactory;

    protected $table = 'course_sections';

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'is_published',
        'total_lessons',
        'total_duration',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the course that owns the section.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lessons for the section.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'section_id')->orderBy('sort_order');
    }

    /**
     * Scope a query to only published sections.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Get published lessons.
     */
    public function getPublishedLessons()
    {
        return $this->lessons()->published()->get();
    }

    /**
     * Update lesson counts.
     */
    public function updateLessonCounts(): void
    {
        $lessons = $this->lessons()->published()->get();

        $this->update([
            'total_lessons' => $lessons->count(),
            'total_duration' => $lessons->sum('duration_minutes'),
        ]);
    }
}
