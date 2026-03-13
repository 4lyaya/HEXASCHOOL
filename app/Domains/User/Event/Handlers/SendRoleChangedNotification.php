<?php

namespace App\Domains\User\Events\Handlers;

use App\Domains\User\Events\UserRoleChanged;
use App\Domains\User\Models\User;
use App\Notifications\UserRoleChanged as UserRoleChangedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendRoleChangedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserRoleChanged $event): void
    {
        // Notify the user
        $event->user->notify(new UserRoleChangedNotification(
            $event->oldRole,
            $event->newRole,
            $event->changedBy
        ));

        // Notify admins if it's a major role change
        if ($event->newRole->level >= 50 || ($event->oldRole && $event->oldRole->level >= 50)) {
            $admins = User::whereHas('roles', fn($q) => $q->whereIn('slug', ['admin', 'super-admin']))
                ->get();

            Notification::send($admins, new UserRoleChangedNotification(
                $event->oldRole,
                $event->newRole,
                $event->changedBy,
                $event->user
            ));
        }
    }
}
