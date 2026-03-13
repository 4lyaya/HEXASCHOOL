<?php

namespace App\Traits;

use App\Domains\Notification\Models\NotificationPreference;

trait HasNotificationPreferences
{
    public function notificationPreferences()
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function getNotificationPreferences(): NotificationPreference
    {
        return $this->notificationPreferences ?? $this->createDefaultNotificationPreferences();
    }

    public function createDefaultNotificationPreferences(): NotificationPreference
    {
        return $this->notificationPreferences()->create([]);
    }

    public function updateNotificationPreferences(array $data): NotificationPreference
    {
        $preferences = $this->getNotificationPreferences();
        $preferences->update($data);

        return $preferences;
    }

    public function shouldReceiveNotification(string $type, string $channel = 'email'): bool
    {
        $preferences = $this->getNotificationPreferences();
        return $preferences->shouldSend($type, $channel);
    }

    public function markNotificationsAsRead(?string $notificationId = null): int
    {
        if ($notificationId) {
            $this->notifications()
                ->where('id', $notificationId)
                ->update(['read_at' => now()]);
            return 1;
        }

        return $this->unreadNotifications()->update(['read_at' => now()]);
    }

    public function getUnreadNotificationsCount(): int
    {
        return $this->unreadNotifications()->count();
    }

    public function getRecentNotifications(int $limit = 10)
    {
        return $this->notifications()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
