<?php
// database/seeders/RoleSeeder.php

namespace Database\Seeders;

use App\Domains\Role\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Role::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Memiliki akses penuh ke semua fitur',
                'color' => '#EF4444', // Red
                'level' => 999,
                'is_deletable' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Mengelola platform dan user',
                'color' => '#F97316', // Orange
                'level' => 100,
                'is_deletable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Instructor',
                'slug' => 'instructor',
                'description' => 'Membuat dan mengelola kursus',
                'color' => '#3B82F6', // Blue
                'level' => 50,
                'is_deletable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Mengikuti kursus dan belajar',
                'color' => '#10B981', // Green
                'level' => 10,
                'is_deletable' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        $this->command->info('Roles seeded successfully!');
    }
}
