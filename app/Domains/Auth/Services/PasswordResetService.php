<?php

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Events\PasswordResetRequested;
use App\Domains\Auth\Mail\ResetPasswordMail;
use App\Domains\Auth\Repositories\Contracts\AuthRepositoryInterface;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

class PasswordResetService
{
    public function __construct(
        private AuthRepositoryInterface $authRepository,
        private UserRepositoryInterface $userRepository
    ) {}

    public function sendResetLink(string $email): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            // Jangan kasih tahu kalau email tidak ada (security)
            return true;
        }

        $token = $this->authRepository->createPasswordResetToken($email);

        // Send email
        Mail::to($email)->send(new ResetPasswordMail($token, $email));

        // Fire event
        Event::dispatch(new PasswordResetRequested($user));

        return true;
    }

    public function resetPassword(string $token, string $email, string $password): bool
    {
        $validToken = $this->authRepository->findValidToken($token, $email);

        if (!$validToken) {
            throw new \Exception('Token reset password tidak valid atau sudah kadaluarsa.');
        }

        // Reset password
        $success = $this->authRepository->resetPassword($email, $password);

        if ($success) {
            // Hapus token
            $this->authRepository->deleteToken($email);
        }

        return $success;
    }
}
