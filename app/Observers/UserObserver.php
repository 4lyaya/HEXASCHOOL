<?php

namespace App\Observers;

use App\Domains\User\Models\User;
use Illuminate\Support\Facades\Cache;

class UserObserver
{
    public function created(User $user): void
    {
        Cache::forget('users.count');

        activity()
            ->performedOn($user)
            ->causedBy($user)
            ->log('registered');
    }

    public function updated(User $user): void
    {
        Cache::forget('user.' . $user->id);

        if ($user->isDirty('last_login_at')) {
            activity()
                ->performedOn($user)
                ->causedBy($user)
                ->withProperties(['ip' => request()->ip()])
                ->log('logged_in');
        }

        if ($user->isDirty('email_verified_at') && $user->email_verified_at) {
            activity()
                ->performedOn($user)
                ->causedBy($user)
                ->log('verified_email');
        }
    }

    public function deleted(User $user): void
    {
        Cache::forget('user.' . $user->id);
        Cache::forget('users.count');
    }
}
