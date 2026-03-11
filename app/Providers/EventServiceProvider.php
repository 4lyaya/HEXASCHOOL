<?php
// app/Providers/EventServiceProvider.php

namespace App\Providers;

use App\Domains\Auth\Events\Handlers\SendWelcomeNotification;
use App\Domains\Auth\Events\PasswordResetRequested;
use App\Domains\Auth\Events\UserRegistered;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // Bawaan Laravel - untuk kirim email verifikasi
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // Custom events
        UserRegistered::class => [
            SendWelcomeNotification::class,
        ],

        PasswordResetRequested::class => [
            // Bisa tambah listener untuk log atau notifikasi admin
        ],

        \App\Domains\Discussion\Events\NewDiscussionPosted::class => [
            \App\Domains\Discussion\Listeners\NotifyCourseParticipants::class,
            \App\Domains\Discussion\Listeners\SendMentionNotifications::class,
        ],

        \App\Domains\Discussion\Events\NewReplyPosted::class => [
            \App\Domains\Discussion\Listeners\NotifyDiscussionParticipants::class,
            \App\Domains\Discussion\Listeners\SendMentionNotifications::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
