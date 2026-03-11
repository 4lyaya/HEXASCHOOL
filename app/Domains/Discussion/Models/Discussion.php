<?php

namespace App\Domains\Discussion\Models;

use App\Domains\Course\Models\Course;
use App\Domains\Course\Models\Lesson;
use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Discussion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'title',
        'content',
        'type',
        'is_pinned',
        'is_locked',
        'views_count',
        'replies_count',
        'likes_count',
        'tags',
        'last_reply_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_locked' => 'boolean',
        'views_count' => 'integer',
        'replies_count' => 'integer',
        'likes_count' => 'integer',
        'tags' => 'array',
        'last_reply_at' => 'datetime',
    ];

    /**
     * Get the user that created the discussion.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course that owns the discussion.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson that owns the discussion.
     */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Get the replies for the discussion.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(DiscussionReply::class)->orderBy('created_at');
    }

    /**
     * Get the votes for the discussion.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(DiscussionVote::class);
    }

    /**
     * Scope a query to only pinned discussions.
     */
    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    /**
     * Scope a query to only unlocked discussions.
     */
    public function scopeUnlocked($query)
    {
        return $query->where('is_locked', false);
    }

    /**
     * Scope a query by type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to popular discussions.
     */
    public function scopePopular($query)
    {
        return $query->orderBy('views_count', 'desc')
            ->orderBy('replies_count', 'desc');
    }

    /**
     * Scope a query to recent discussions.
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('last_reply_at', 'desc')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Increment views count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Check if user has voted.
     */
    public function hasUserVoted(int $userId): bool
    {
        return $this->votes()
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Get user's vote.
     */
    public function getUserVote(int $userId): ?DiscussionVote
    {
        return $this->votes()
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Add or remove vote.
     */
    public function toggleVote(int $userId): bool
    {
        $vote = $this->getUserVote($userId);

        if ($vote) {
            $vote->delete();
            $this->decrement('likes_count');
            return false; // Vote removed
        } else {
            $this->votes()->create(['user_id' => $userId]);
            $this->increment('likes_count');
            return true; // Vote added
        }
    }

    /**
     * Get the latest reply.
     */
    public function getLatestReplyAttribute(): ?DiscussionReply
    {
        return $this->replies()->latest()->first();
    }

    /**
     * Get the solution reply.
     */
    public function getSolutionReplyAttribute(): ?DiscussionReply
    {
        return $this->replies()->where('is_solution', true)->first();
    }

    /**
     * Check if discussion has solution.
     */
    public function hasSolution(): bool
    {
        return $this->replies()->where('is_solution', true)->exists();
    }

    /**
     * Get participant count.
     */
    public function getParticipantCountAttribute(): int
    {
        $userIds = $this->replies()->pluck('user_id')->push($this->user_id)->unique();
        return $userIds->count();
    }

    /**
     * Get excerpt of content.
     */
    public function getExcerptAttribute(int $length = 150): string
    {
        return strlen($this->content) > $length
            ? substr($this->content, 0, $length) . '...'
            : $this->content;
    }

    /**
     * Format for activity feed.
     */
    public function toActivityFeed(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'type' => $this->type,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'avatar' => $this->user->avatar_url,
            ],
            'course' => [
                'id' => $this->course->id,
                'title' => $this->course->title,
                'slug' => $this->course->slug,
            ],
            'stats' => [
                'views' => $this->views_count,
                'replies' => $this->replies_count,
                'likes' => $this->likes_count,
            ],
            'last_reply_at' => $this->last_reply_at?->diffForHumans(),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}
