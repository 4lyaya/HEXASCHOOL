<?php

namespace App\Domains\Notification\Services;

use App\Domains\Notification\Models\NotificationPreference;
use App\Domains\User\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(User $user, Notification $notification, string $type): void
    {
        $preferences = $this->getPreferences($user);

        // Try email
        if ($preferences->shouldSend($type, 'email')) {
            try {
                $user->notify($notification);
                Log::info('Notification sent via email', [
                    'user_id' => $user->id,
                    'type' => $type,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send email notification', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Try push (if implemented)
        if ($preferences->shouldSend($type, 'push')) {
            // Implement push notification
        }

        // Try SMS (if implemented)
        if ($preferences->shouldSend($type, 'sms')) {
            // Implement SMS
        }
    }

    public function sendBulk(array $userIds, Notification $notification, string $type): array
    {
        $results = [
            'sent' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($userIds as $userId) {
            try {
                $user = User::find($userId);

                if (!$user) {
                    $results['failed']++;
                    continue;
                }

                $preferences = $this->getPreferences($user);

                if ($preferences->shouldSend($type)) {
                    $user->notify($notification);
                    $results['sent']++;
                } else {
                    $results['skipped']++;
                }

                // Rate limiting
                if ($results['sent'] % 50 == 0) {
                    sleep(1);
                }
            } catch (\Exception $e) {
                $results['failed']++;
                Log::error('Bulk notification failed', [
                    'user_id' => $userId,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return $results;
    }

    public function getPreferences(User $user): NotificationPreference
    {
        return $user->notificationPreferences ?? $this->createDefaultPreferences($user);
    }

    public function updatePreferences(User $user, array $data): NotificationPreference
    {
        $preferences = $this->getPreferences($user);
        $preferences->update($data);

        return $preferences;
    }

    private function createDefaultPreferences(User $user): NotificationPreference
    {
        return NotificationPreference::create([
            'user_id' => $user->id,
        ]);
    }

    public function getDigest(User $user, string $frequency = 'daily'): array
    {
        $since = match ($frequency) {
            'hourly' => now()->subHour(),
            'daily' => now()->subDay(),
            'weekly' => now()->subWeek(),
            'monthly' => now()->subMonth(),
            default => now()->subDay(),
        };

        $notifications = $user->notifications()
            ->where('created_at', '>=', $since)
            ->where('read_at', null)
            ->get();

        return [
            'frequency' => $frequency,
            'period' => [
                'from' => $since,
                'to' => now(),
            ],
            'total' => $notifications->count(),
            'notifications' => $notifications,
            'grouped' => $notifications->groupBy('type'),
        ];
    }

    public function markAsRead(User $user, ?string $notificationId = null): int
    {
        if ($notificationId) {
            $user->notifications()
                ->where('id', $notificationId)
                ->update(['read_at' => now()]);
            return 1;
        }

        return $user->unreadNotifications()->update(['read_at' => now()]);
    }

    public function getUnreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    public function cleanupOldNotifications(int $days = 30): int
    {
        return User::notifications()
            ->where('created_at', '<', now()->subDays($days))
            ->delete();
    }
}
