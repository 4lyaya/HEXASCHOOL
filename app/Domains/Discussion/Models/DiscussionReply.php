<?php

namespace App\Domains\Discussion\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscussionReply extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'discussion_id',
        'user_id',
        'content',
        'is_solution',
        'is_edited',
        'edited_at',
        'likes_count',
        'mentions',
    ];

    protected $casts = [
        'is_solution' => 'boolean',
        'is_edited' => 'boolean',
        'likes_count' => 'integer',
        'mentions' => 'array',
        'edited_at' => 'datetime',
    ];

    /**
     * Get the discussion that owns the reply.
     */
    public function discussion(): BelongsTo
    {
        return $this->belongsTo(Discussion::class);
    }

    /**
     * Get the user that created the reply.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the votes for the reply.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(DiscussionVote::class);
    }

    /**
     * Scope a query to only solution replies.
     */
    public function scopeSolutions($query)
    {
        return $query->where('is_solution', true);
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
     * Mark as solution.
     */
    public function markAsSolution(): void
    {
        // Unmark previous solution if exists
        $this->discussion->replies()
            ->where('is_solution', true)
            ->update(['is_solution' => false]);

        $this->update(['is_solution' => true]);
    }

    /**
     * Mark as edited.
     */
    public function markAsEdited(): void
    {
        $this->update([
            'is_edited' => true,
            'edited_at' => now(),
        ]);
    }

    /**
     * Get excerpt of content.
     */
    public function getExcerptAttribute(int $length = 100): string
    {
        return strlen($this->content) > $length
            ? substr($this->content, 0, $length) . '...'
            : $this->content;
    }

    /**
     * Check if reply is by discussion author.
     */
    public function isByAuthor(): bool
    {
        return $this->user_id === $this->discussion->user_id;
    }

    /**
     * Check if reply is by instructor.
     */
    public function isByInstructor(): bool
    {
        return $this->user->isInstructor() &&
            $this->user_id === $this->discussion->course->instructor_id;
    }

    /**
     * Get mentioned users.
     */
    public function getMentionedUsers(): array
    {
        if (!$this->mentions) {
            return [];
        }

        return User::whereIn('id', $this->mentions)->get()->toArray();
    }

    /**
     * Format for API response.
     */
    public function toApiResponse(): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'is_solution' => $this->is_solution,
            'is_edited' => $this->is_edited,
            'edited_at' => $this->edited_at?->diffForHumans(),
            'likes_count' => $this->likes_count,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'avatar' => $this->user->avatar_url,
                'role' => $this->user->roles->first()?->name,
                'is_instructor' => $this->isByInstructor(),
                'is_author' => $this->isByAuthor(),
            ],
            'mentions' => $this->mentions,
            'created_at' => $this->created_at->diffForHumans(),
            'created_at_raw' => $this->created_at->toISOString(),
        ];
    }
}
