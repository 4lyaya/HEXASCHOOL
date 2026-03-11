<?php

namespace App\Domains\User\Repositories\Contracts;

use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function findByUsername(string $username): ?User;
    public function create(array $data): User;
    public function update(User $user, array $data): bool;
    public function delete(User $user): bool;
    public function assignRole(User $user, int $roleId, ?int $assignedBy = null): void;
    public function getUserRoles(User $user): Collection;
}
