<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            TrackSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
        ]);

        $this->command->info('All database seeds completed successfully!');
        $this->command->warn('====================================');
        $this->command->info('Super Admin: superadmin@hexaschool.id / Admin@123456');
        $this->command->info('Admin: admin@hexaschool.id / Admin@123456');
        $this->command->info('Instructor: budi@hexaschool.id / Instructor@123');
        $this->command->info('Student: student1@example.com / Student@123');
        $this->command->warn('====================================');
    }
}
