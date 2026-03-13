<?php
// app/Domains/User/Models/User.php

namespace App\Domains\User\Models;

use App\Domains\Role\Models\Role;
use App\Domains\Track\Models\Track;
use App\Traits\HasRoles;
use App\Traits\HasTrack;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HasTrack;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'avatar',
        'bio',
        'phone',
        'date_of_birth',
        'school_name',
        'gender',
        'track_id',
        'track_selected_at',
        'is_active',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'track_selected_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'date_of_birth' => 'date',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * Get the track that the user belongs to.
     */
    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }

    /**
     * Get the roles assigned to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role')
            ->withPivot('assigned_by', 'assigned_at')
            ->withTimestamps();
    }

    /**
     * Check if user account is active.
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Check if user has verified email.
     */
    public function hasVerifiedEmail(): bool
    {
        return !is_null($this->email_verified_at);
    }

    /**
     * Mark email as verified.
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=9333EA&background=EBF4FF';
    }

    /**
     * Get the user's initials.
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
            }
        }

        return substr($initials, 0, 2);
    }

    /**
     * Get the discussions created by the user.
     */
    public function discussions()
    {
        return $this->hasMany(\App\Domains\Discussion\Models\Discussion::class);
    }

    /**
     * Get the replies posted by the user.
     */
    public function replies()
    {
        return $this->hasMany(\App\Domains\Discussion\Models\DiscussionReply::class);
    }

    /**
     * Get the certificates earned by the user.
     */
    public function certificates()
    {
        return $this->hasMany(\App\Domains\Course\Models\Certificate::class);
    }

    /**
     * Get notification preferences for the user.
     */
    public function notificationPreferences()
    {
        return $this->hasOne(\App\Domains\Notification\Models\NotificationPreference::class);
    }

    /**
     * Get notification preferences or create default.
     */
    public function getNotificationPreferencesAttribute()
    {
        return $this->notificationPreferences()->firstOrCreate([]);
    }
}
