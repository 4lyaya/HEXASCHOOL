<?php
// app/Domains/Auth/Services/LoginService.php

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Repositories\Contracts\AuthRepositoryInterface;
use App\Domains\User\Models\User;
use App\Domains\User\Services\UserService;
use App\Exceptions\Auth\AccountInactiveException;
use App\Exceptions\Auth\EmailNotVerifiedException;
use App\Exceptions\Auth\InvalidCredentialsException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginService
{
    public function __construct(
        private AuthRepositoryInterface $authRepository,
        private UserService $userService
    ) {}

    public function login(string $email, string $password, bool $remember = false): User
    {
        $user = $this->authRepository->attemptLogin($email, $password);

        if (!$user) {
            throw new InvalidCredentialsException();
        }

        // Cek user aktif
        if (!$user->isActive()) {
            Log::warning('Inactive account login attempt', [
                'user_id' => $user->id,
                'email' => $email,
                'ip' => request()->ip()
            ]);
            throw new AccountInactiveException();
        }

        // Cek email terverifikasi
        if (!$user->hasVerifiedEmail()) {
            throw new EmailNotVerifiedException();
        }

        // Login
        Auth::login($user, $remember);

        // Update last login
        $this->userService->updateLastLogin($user, request()->ip());

        Log::info('User logged in successfully', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => request()->ip()
        ]);

        return $user;
    }

    public function logout(): void
    {
        $user = Auth::user();

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        if ($user) {
            Log::info('User logged out', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip()
            ]);
        }
    }
}
