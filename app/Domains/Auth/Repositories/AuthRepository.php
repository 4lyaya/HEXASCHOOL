<?php
// app/Domains/Auth/Repositories/AuthRepository.php

namespace App\Domains\Auth\Repositories;

use App\Domains\Auth\Repositories\Contracts\AuthRepositoryInterface;
use App\Domains\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthRepository implements AuthRepositoryInterface
{
    public function attemptLogin(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            // Log failed login attempt
            Log::warning('Failed login attempt', ['email' => $email, 'ip' => request()->ip()]);
            return null;
        }

        return $user;
    }

    public function createPasswordResetToken(string $email): string
    {
        // Hapus token lama
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        $token = Str::random(64);

        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Log password reset request
        Log::info('Password reset requested', ['email' => $email, 'ip' => request()->ip()]);

        return $token;
    }

    public function findValidToken(string $token, string $email): ?object
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record) {
            return null;
        }

        // Cek valid (60 menit)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return null;
        }

        if (!Hash::check($token, $record->token)) {
            return null;
        }

        return $record;
    }

    public function resetPassword(string $email, string $password): bool
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            return false;
        }

        $updated = $user->update([
            'password' => Hash::make($password),
        ]);

        if ($updated) {
            Log::info('Password reset successful', ['email' => $email, 'ip' => request()->ip()]);
        }

        return $updated;
    }

    public function deleteToken(string $email): void
    {
        DB::table('password_reset_tokens')->where('email', $email)->delete();
    }
}
