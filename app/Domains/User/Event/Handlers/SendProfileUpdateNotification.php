<?php

namespace App\Domains\User\Events\Handlers;

use App\Domains\User\Events\UserProfileUpdated;
use App\Notifications\ProfileUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendProfileUpdateNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(UserProfileUpdated $event): void
    {
        $event->user->notify(new ProfileUpdated($event->oldData, $event->newData));
    }
}
