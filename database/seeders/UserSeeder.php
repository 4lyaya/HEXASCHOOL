<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Domains\Role\Models\Role;
use App\Domains\Track\Models\Track;
use App\Domains\User\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        DB::table('user_role')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $adminRole = Role::where('slug', 'admin')->first();
        $instructorRole = Role::where('slug', 'instructor')->first();
        $studentRole = Role::where('slug', 'student')->first();

        $tracks = Track::all();

        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@hexaschool.id',
            'username' => 'superadmin',
            'password' => Hash::make('Admin@123456'),
            'email_verified_at' => now(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($superAdminRole) {
            $superAdmin->roles()->attach($superAdminRole->id, [
                'assigned_by' => $superAdmin->id,
                'assigned_at' => now(),
            ]);
        }

        // Create Admin
        $admin = User::create([
            'name' => 'Platform Admin',
            'email' => 'admin@hexaschool.id',
            'username' => 'platformadmin',
            'password' => Hash::make('Admin@123456'),
            'email_verified_at' => now(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($adminRole) {
            $admin->roles()->attach($adminRole->id, [
                'assigned_by' => $superAdmin->id,
                'assigned_at' => now(),
            ]);
        }

        // Create Instructors
        $instructors = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@hexaschool.id',
                'username' => 'budisantoso',
                'track_id' => $tracks->where('slug', 'web-developer')->first()?->id,
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@hexaschool.id',
                'username' => 'sitirahayu',
                'track_id' => $tracks->where('slug', 'mobile-developer')->first()?->id,
            ],
            [
                'name' => 'Joko Widodo',
                'email' => 'joko@hexaschool.id',
                'username' => 'jokowidodo',
                'track_id' => $tracks->where('slug', 'game-developer')->first()?->id,
            ],
        ];

        foreach ($instructors as $instructorData) {
            $instructor = User::create([
                'name' => $instructorData['name'],
                'email' => $instructorData['email'],
                'username' => $instructorData['username'],
                'password' => Hash::make('Instructor@123'),
                'track_id' => $instructorData['track_id'],
                'track_selected_at' => now(),
                'email_verified_at' => now(),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($instructorRole) {
                $instructor->roles()->attach($instructorRole->id, [
                    'assigned_by' => $admin->id,
                    'assigned_at' => now(),
                ]);
            }
        }

        // Create sample students (10 students)
        for ($i = 1; $i <= 10; $i++) {
            $track = $tracks->random();

            $student = User::create([
                'name' => "Student $i",
                'email' => "student$i@example.com",
                'username' => "student$i",
                'password' => Hash::make('Student@123'),
                'track_id' => $track->id,
                'track_selected_at' => now(),
                'email_verified_at' => $i % 3 == 0 ? null : now(), // Some unverified
                'is_active' => $i != 5, // Student 5 is inactive
                'school_name' => $i % 2 == 0 ? 'SMA Negeri ' . rand(1, 10) : null,
                'date_of_birth' => now()->subYears(rand(15, 20))->subDays(rand(1, 365)),
                'gender' => $i % 2 == 0 ? 'male' : 'female',
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ]);

            if ($studentRole) {
                $student->roles()->attach($studentRole->id, [
                    'assigned_by' => $admin->id,
                    'assigned_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        $this->command->info('Users seeded successfully!');
    }
}
