<?php

namespace App\Domains\Role\Repositories;

use App\Domains\Role\Models\Permission;
use App\Domains\Role\Repositories\Contracts\PermissionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PermissionRepository implements PermissionRepositoryInterface
{
    public function findById(int $id): ?Permission
    {
        return Permission::find($id);
    }

    public function findBySlug(string $slug): ?Permission
    {
        return Permission::where('slug', $slug)->first();
    }

    public function getAll(): Collection
    {
        return Permission::orderBy('sort_order')->get();
    }

    public function getByModule(string $module): Collection
    {
        return Permission::byModule($module)->get();
    }

    public function getGrouped(): array
    {
        return Permission::orderBy('sort_order')
            ->get()
            ->groupBy('group')
            ->toArray();
    }
}
