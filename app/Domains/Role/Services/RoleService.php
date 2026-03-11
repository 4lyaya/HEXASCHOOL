<?php

namespace App\Domains\Role\Services;

use App\Domains\Role\Models\Role;
use App\Domains\Role\Repositories\Contracts\PermissionRepositoryInterface;
use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;

class RoleService
{
    public function __construct(
        private RoleRepositoryInterface $roleRepository,
        private PermissionRepositoryInterface $permissionRepository
    ) {}

    public function getRoleBySlug(string $slug): ?Role
    {
        return $this->roleRepository->findBySlug($slug);
    }

    public function getAllRoles(): array
    {
        return $this->roleRepository->getAll()->toArray();
    }

    public function getPermissionsGrouped(): array
    {
        return $this->permissionRepository->getGrouped();
    }

    public function updateRolePermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->roleRepository->findById($roleId);

        if (!$role) {
            throw new \Exception('Role not found');
        }

        if (!$role->is_deletable && $role->slug === 'super-admin') {
            // Super admin gets all permissions automatically
            $allPermissions = $this->permissionRepository->getAll();
            $permissionIds = $allPermissions->pluck('id')->toArray();
        }

        $this->roleRepository->syncPermissions($role, $permissionIds);
    }

    public function roleHasPermission(Role $role, string $permissionSlug): bool
    {
        return $role->hasPermission($permissionSlug);
    }
}
