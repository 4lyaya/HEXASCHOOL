<?php

namespace App\Domains\Course\Models;

use App\Domains\Track\Models\Track;
use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasSlug;

class Course extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'track_id',
        'instructor_id',
        'title',
        'slug',
        'description',
        'short_description',
        'thumbnail',
        'cover_image',
        'level',
        'duration_minutes',
        'total_lessons',
        'total_quizzes',
        'price',
        'is_free',
        'is_published',
        'published_at',
        'sort_order',
        'prerequisites',
        'learning_objectives',
        'tags',
        'enrollment_count',
        'rating_count',
        'average_rating',
        'is_featured',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'prerequisites' => 'array',
        'learning_objectives' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

    protected $attributes = [
        'is_free' => true,
        'is_published' => false,
    ];

    /**
     * Get the track that owns the course.
     */
    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    /**
     * Get the instructor that owns the course.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the sections for the course.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(CourseSection::class)->orderBy('sort_order');
    }

    /**
     * Get the lessons for the course.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Get the enrollments for the course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the certificates for the course.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Get the discussions for the course.
     */
    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class);
    }

    /**
     * Scope a query to only published courses.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope a query to only free courses.
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * Scope a query to only featured courses.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query by level.
     */
    public function scopeByLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope a query by track.
     */
    public function scopeByTrack($query, int $trackId)
    {
        return $query->where('track_id', $trackId);
    }

    /**
     * Get the thumbnail URL.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }

        return asset('images/course-default.jpg');
    }

    /**
     * Get the cover image URL.
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }

        return asset('images/cover-default.jpg');
    }

    /**
     * Check if user is enrolled.
     */
    public function isUserEnrolled(int $userId): bool
    {
        return $this->enrollments()
            ->where('user_id', $userId)
            ->whereIn('status', ['active', 'completed'])
            ->exists();
    }

    /**
     * Get user enrollment.
     */
    public function getUserEnrollment(int $userId): ?Enrollment
    {
        return $this->enrollments()
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Increment enrollment count.
     */
    public function incrementEnrollmentCount(): void
    {
        $this->increment('enrollment_count');
    }

    /**
     * Decrement enrollment count.
     */
    public function decrementEnrollmentCount(): void
    {
        $this->decrement('enrollment_count');
    }

    /**
     * Update rating.
     */
    public function updateRating(float $newRating): void
    {
        $totalRating = ($this->average_rating * $this->rating_count) + $newRating;
        $this->rating_count++;
        $this->average_rating = round($totalRating / $this->rating_count, 2);
        $this->save();
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0) {
            return "{$hours} jam " . ($minutes > 0 ? "{$minutes} menit" : "");
        }

        return "{$minutes} menit";
    }

    /**
     * Get progress for user.
     */
    public function getUserProgress(int $userId): array
    {
        $enrollment = $this->getUserEnrollment($userId);

        if (!$enrollment) {
            return [
                'percentage' => 0,
                'completed_lessons' => 0,
                'total_lessons' => $this->total_lessons,
            ];
        }

        return [
            'percentage' => $enrollment->progress_percentage,
            'completed_lessons' => $enrollment->completed_lessons,
            'total_lessons' => $enrollment->total_lessons,
        ];
    }
}
