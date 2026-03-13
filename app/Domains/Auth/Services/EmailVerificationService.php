<?php

namespace App\Domains\Auth\Services;

use App\Domains\User\Models\User;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;

class EmailVerificationService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    /**
     * Send verification email
     */
    public function sendVerificationEmail(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            throw new \Exception('Email already verified');
        }

        $user->sendEmailVerificationNotification();

        Log::info('Verification email sent', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);
    }

    /**
     * Verify email
     */
    public function verifyEmail(User $user, string $hash): bool
    {
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw new \Exception('Invalid verification link');
        }

        if ($user->hasVerifiedEmail()) {
            return true;
        }

        $verified = $user->markEmailAsVerified();

        if ($verified) {
            event(new Verified($user));

            Log::info('Email verified', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
        }

        return $verified;
    }

    /**
     * Generate verification URL
     */
    public function generateVerificationUrl(User $user): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );
    }

    /**
     * Resend verification email with rate limiting
     */
    public function resendVerificationEmail(User $user): void
    {
        $key = 'verification:' . $user->id;

        if (cache()->has($key)) {
            throw new \Exception('Please wait before requesting another verification email');
        }

        $this->sendVerificationEmail($user);

        // Set rate limit (1 minute)
        cache()->put($key, true, now()->addMinute());
    }

    /**
     * Check if verification link is expired
     */
    public function isVerificationLinkExpired(string $url): bool
    {
        return !URL::hasValidSignature($url);
    }

    /**
     * Get unverified users count
     */
    public function getUnverifiedCount(): int
    {
        return User::whereNull('email_verified_at')->count();
    }

    /**
     * Clean up expired verification tokens
     */
    public function cleanupExpiredTokens(): int
    {
        // This would be implemented if we store tokens in database
        // For Laravel's built-in, we don't need this

        return 0;
    }
}
