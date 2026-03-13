<?php

namespace App\Domains\Notification\Models;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $table = 'notification_preferences';

    protected $fillable = [
        'user_id',
        'email_notifications',
        'push_notifications',
        'sms_notifications',
        'course_updates',
        'discussion_replies',
        'new_courses',
        'promotions',
        'reminders',
        'digest_frequency',
        'quiet_hours_start',
        'quiet_hours_end',
        'timezone',
    ];

    protected $casts = [
        'email_notifications' => 'boolean',
        'push_notifications' => 'boolean',
        'sms_notifications' => 'boolean',
        'course_updates' => 'boolean',
        'discussion_replies' => 'boolean',
        'new_courses' => 'boolean',
        'promotions' => 'boolean',
        'reminders' => 'boolean',
        'quiet_hours_start' => 'datetime:H:i',
        'quiet_hours_end' => 'datetime:H:i',
    ];

    protected $attributes = [
        'email_notifications' => true,
        'push_notifications' => true,
        'sms_notifications' => false,
        'course_updates' => true,
        'discussion_replies' => true,
        'new_courses' => true,
        'promotions' => false,
        'reminders' => true,
        'digest_frequency' => 'daily',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shouldSend(string $type, string $channel = 'email'): bool
    {
        // Check if notifications are enabled for this channel
        if (!$this->{"{$channel}_notifications"}) {
            return false;
        }

        // Check specific type
        if (!$this->$type) {
            return false;
        }

        // Check quiet hours
        if ($this->quiet_hours_start && $this->quiet_hours_end) {
            $now = now($this->timezone ?? 'UTC');
            $start = now($this->timezone)->setTimeFromTimeString($this->quiet_hours_start);
            $end = now($this->timezone)->setTimeFromTimeString($this->quiet_hours_end);

            if ($now->between($start, $end)) {
                return false;
            }
        }

        return true;
    }

    public function getDigestSchedule(): string
    {
        return match ($this->digest_frequency) {
            'hourly' => '0 * * * *',
            'daily' => '0 8 * * *',
            'weekly' => '0 8 * * 1',
            'monthly' => '0 8 1 * *',
            default => '0 8 * * *',
        };
    }
}
