<?php
// app/Domains/Role/Repositories/RoleRepository.php (dengan cache)

namespace App\Domains\Role\Repositories;

use App\Domains\Role\Models\Role;
use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class RoleRepository implements RoleRepositoryInterface
{
    public function findById(int $id): ?Role
    {
        return Cache::remember('role.' . $id, 3600, function () use ($id) {
            return Role::with('permissions')->find($id);
        });
    }

    public function findBySlug(string $slug): ?Role
    {
        return Cache::remember('role.slug.' . $slug, 3600, function () use ($slug) {
            return Role::where('slug', $slug)->first();
        });
    }

    public function getAll(): Collection
    {
        return Cache::remember('roles.all', 3600, function () {
            return Role::orderBy('level', 'desc')->get();
        });
    }

    public function getByLevel(int $level): Collection
    {
        return Cache::remember('roles.level.' . $level, 3600, function () use ($level) {
            return Role::where('level', '>=', $level)->get();
        });
    }

    public function syncPermissions(Role $role, array $permissionIds): void
    {
        $role->permissions()->sync($permissionIds);

        // Clear cache
        Cache::forget('role.' . $role->id);
        Cache::forget('permissions.all');
        Cache::forget('permissions.grouped');
    }

    public function getPermissions(Role $role): Collection
    {
        return Cache::remember('role.permissions.' . $role->id, 3600, function () use ($role) {
            return $role->permissions;
        });
    }
}
