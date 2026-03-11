<?php

namespace App\Domains\Role\Repositories\Contracts;

use App\Domains\Role\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

interface PermissionRepositoryInterface
{
    public function findById(int $id): ?Permission;
    public function findBySlug(string $slug): ?Permission;
    public function getAll(): Collection;
    public function getByModule(string $module): Collection;
    public function getGrouped(): array;
}
