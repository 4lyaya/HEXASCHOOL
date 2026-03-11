<?php

namespace App\Domains\Auth\Services;

use Illuminate\Support\Facades\Auth;

class LogoutService
{
    public function logout(): void
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    public function logoutAllDevices(int $userId): void
    {
        // Invalidate all sessions for user
        \DB::table('sessions')
            ->where('user_id', $userId)
            ->delete();
    }
}
