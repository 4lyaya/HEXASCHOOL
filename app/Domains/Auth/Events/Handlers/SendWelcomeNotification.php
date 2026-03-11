<?php

namespace App\Domains\Auth\Events\Handlers;

use App\Domains\Auth\Events\UserRegistered;
use App\Domains\Auth\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class SendWelcomeNotification
{
    public function handle(UserRegistered $event): void
    {
        $user = $event->user;

        // Kirim email welcome
        Mail::to($user->email)->send(new WelcomeMail($user));

        // Bisa tambah: Create default profile, assign default avatar, etc
    }
}
