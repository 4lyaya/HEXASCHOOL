<?php

namespace App\Domains\Discussion\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscussionVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'discussion_id',
        'reply_id',
        'vote_type', // 'up' or 'down'
    ];

    protected $casts = [
        'vote_type' => 'string',
    ];

    /**
     * Get the user that owns the vote.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the discussion that owns the vote.
     */
    public function discussion(): BelongsTo
    {
        return $this->belongsTo(Discussion::class);
    }

    /**
     * Get the reply that owns the vote.
     */
    public function reply(): BelongsTo
    {
        return $this->belongsTo(DiscussionReply::class);
    }

    /**
     * Scope a query to only up votes.
     */
    public function scopeUp($query)
    {
        return $query->where('vote_type', 'up');
    }

    /**
     * Scope a query to only down votes.
     */
    public function scopeDown($query)
    {
        return $query->where('vote_type', 'down');
    }

    /**
     * Check if vote is for discussion.
     */
    public function isForDiscussion(): bool
    {
        return !is_null($this->discussion_id);
    }

    /**
     * Check if vote is for reply.
     */
    public function isForReply(): bool
    {
        return !is_null($this->reply_id);
    }
}
