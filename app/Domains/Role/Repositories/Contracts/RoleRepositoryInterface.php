<?php

namespace App\Domains\Role\Repositories\Contracts;

use App\Domains\Role\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleRepositoryInterface
{
    public function findById(int $id): ?Role;
    public function findBySlug(string $slug): ?Role;
    public function getAll(): Collection;
    public function getByLevel(int $level): Collection;
    public function syncPermissions(Role $role, array $permissionIds): void;
    public function getPermissions(Role $role): Collection;
}
