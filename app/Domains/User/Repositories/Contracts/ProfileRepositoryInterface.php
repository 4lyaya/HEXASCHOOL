<?php

namespace App\Domains\User\Repositories\Contracts;

use App\Domains\User\Models\User;

interface ProfileRepositoryInterface
{
    public function getProfile(int $userId): ?User;

    public function updateProfile(int $userId, array $data): bool;

    public function updateAvatar(int $userId, string $avatarPath): bool;

    public function deleteAvatar(int $userId): bool;

    public function updatePassword(int $userId, string $password): bool;

    public function getActivityLog(int $userId, int $limit = 50);

    public function getStatistics(int $userId): array;
}
