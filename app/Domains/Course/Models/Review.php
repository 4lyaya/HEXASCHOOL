<?php

namespace App\Domains\Course\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'enrollment_id',
        'rating',
        'title',
        'content',
        'pros',
        'cons',
        'is_verified',
        'is_featured',
        'helpful_count',
        'reported_count',
        'status',
        'moderated_at',
        'moderated_by',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'helpful_count' => 'integer',
        'reported_count' => 'integer',
        'pros' => 'array',
        'cons' => 'array',
        'moderated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
        'helpful_count' => 0,
        'reported_count' => 0,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByRating($query, int $rating)
    {
        return $query->where('rating', $rating);
    }

    public function approve(int $moderatedBy): bool
    {
        return $this->update([
            'status' => 'approved',
            'moderated_at' => now(),
            'moderated_by' => $moderatedBy,
        ]);
    }

    public function reject(int $moderatedBy): bool
    {
        return $this->update([
            'status' => 'rejected',
            'moderated_at' => now(),
            'moderated_by' => $moderatedBy,
        ]);
    }

    public function markAsFeatured(): bool
    {
        return $this->update(['is_featured' => true]);
    }

    public function markAsHelpful(): void
    {
        $this->increment('helpful_count');
    }

    public function report(): void
    {
        $this->increment('reported_count');
    }
}
