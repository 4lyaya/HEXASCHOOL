<?php
// app/Domains/Auth/Repositories/Contracts/AuthRepositoryInterface.php

namespace App\Domains\Auth\Repositories\Contracts;

use App\Domains\User\Models\User;

interface AuthRepositoryInterface
{
    public function attemptLogin(string $email, string $password): ?User;
    public function createPasswordResetToken(string $email): string;
    public function findValidToken(string $token, string $email): ?object;
    public function resetPassword(string $email, string $password): bool;
    public function deleteToken(string $email): void; // Sinkron: parameter email, bukan token
}
