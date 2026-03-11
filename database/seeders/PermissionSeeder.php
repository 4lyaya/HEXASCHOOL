<?php
// database/seeders/PermissionSeeder.php

namespace Database\Seeders;

use App\Domains\Role\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Permission::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $permissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users', 'group' => 'User Management', 'sort_order' => 10],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users', 'group' => 'User Management', 'sort_order' => 20],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'module' => 'users', 'group' => 'User Management', 'sort_order' => 30],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'module' => 'users', 'group' => 'User Management', 'sort_order' => 40],

            // Role Management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'module' => 'roles', 'group' => 'Role Management', 'sort_order' => 10],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'module' => 'roles', 'group' => 'Role Management', 'sort_order' => 20],
            ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'module' => 'roles', 'group' => 'Role Management', 'sort_order' => 30],
            ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'module' => 'roles', 'group' => 'Role Management', 'sort_order' => 40],
            ['name' => 'Assign Permissions', 'slug' => 'roles.permissions', 'module' => 'roles', 'group' => 'Role Management', 'sort_order' => 50],

            // Track Management
            ['name' => 'View Tracks', 'slug' => 'tracks.view', 'module' => 'tracks', 'group' => 'Track Management', 'sort_order' => 10],
            ['name' => 'Create Tracks', 'slug' => 'tracks.create', 'module' => 'tracks', 'group' => 'Track Management', 'sort_order' => 20],
            ['name' => 'Edit Tracks', 'slug' => 'tracks.edit', 'module' => 'tracks', 'group' => 'Track Management', 'sort_order' => 30],
            ['name' => 'Delete Tracks', 'slug' => 'tracks.delete', 'module' => 'tracks', 'group' => 'Track Management', 'sort_order' => 40],

            // Course Management (untuk nanti)
            ['name' => 'View Courses', 'slug' => 'courses.view', 'module' => 'courses', 'group' => 'Course Management', 'sort_order' => 10],
            ['name' => 'Create Courses', 'slug' => 'courses.create', 'module' => 'courses', 'group' => 'Course Management', 'sort_order' => 20],
            ['name' => 'Edit Courses', 'slug' => 'courses.edit', 'module' => 'courses', 'group' => 'Course Management', 'sort_order' => 30],
            ['name' => 'Delete Courses', 'slug' => 'courses.delete', 'module' => 'courses', 'group' => 'Course Management', 'sort_order' => 40],
            ['name' => 'Publish Courses', 'slug' => 'courses.publish', 'module' => 'courses', 'group' => 'Course Management', 'sort_order' => 50],

            // Reports
            ['name' => 'View Reports', 'slug' => 'reports.view', 'module' => 'reports', 'group' => 'Reports', 'sort_order' => 10],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'module' => 'reports', 'group' => 'Reports', 'sort_order' => 20],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        $this->command->info('Permissions seeded successfully!');
    }
}
