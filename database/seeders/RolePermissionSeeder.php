<?php
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use App\Domains\Role\Models\Permission;
use App\Domains\Role\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_permission')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $superAdmin = Role::where('slug', 'super-admin')->first();
        $admin = Role::where('slug', 'admin')->first();
        $instructor = Role::where('slug', 'instructor')->first();
        $student = Role::where('slug', 'student')->first();

        $allPermissions = Permission::all();

        // Super Admin gets all permissions
        if ($superAdmin) {
            $superAdmin->permissions()->sync($allPermissions->pluck('id')->toArray());
        }

        // Admin gets specific permissions
        if ($admin) {
            $adminPermissions = Permission::whereIn('slug', [
                'users.view',
                'users.create',
                'users.edit',
                'roles.view',
                'tracks.view',
                'tracks.create',
                'tracks.edit',
                'courses.view',
                'courses.create',
                'courses.edit',
                'courses.publish',
                'reports.view',
                'reports.export',
            ])->pluck('id')->toArray();

            $admin->permissions()->sync($adminPermissions);
        }

        // Instructor gets specific permissions
        if ($instructor) {
            $instructorPermissions = Permission::whereIn('slug', [
                'courses.view',
                'courses.create',
                'courses.edit',
            ])->pluck('id')->toArray();

            $instructor->permissions()->sync($instructorPermissions);
        }

        // Student gets only view permissions
        if ($student) {
            $studentPermissions = Permission::whereIn('slug', [
                'courses.view',
            ])->pluck('id')->toArray();

            $student->permissions()->sync($studentPermissions);
        }

        $this->command->info('Role permissions seeded successfully!');
    }
}
