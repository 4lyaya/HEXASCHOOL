<?php
// database/seeders/TrackSeeder.php

namespace Database\Seeders;

use App\Domains\Track\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Track::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $tracks = [
            [
                'name' => 'Web Developer',
                'slug' => 'web-developer',
                'description' => 'Pelajari cara membangun website modern menggunakan HTML, CSS, JavaScript, PHP/Laravel, dan database. Cocok untuk kamu yang ingin menjadi full-stack web developer.',
                'icon' => 'fa-globe',
                'color' => '#9333EA', // Purple
                'order' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mobile Developer',
                'slug' => 'mobile-developer',
                'description' => 'Buat aplikasi mobile untuk Android dan iOS menggunakan Flutter atau React Native. Pelajari cara membuat UI/UX yang menarik dan integrasi dengan backend.',
                'icon' => 'fa-mobile-alt',
                'color' => '#7C3AED', // Violet
                'order' => 20,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Game Developer',
                'slug' => 'game-developer',
                'description' => 'Buat game seru menggunakan Unity dan C#. Pelajari konsep game development, physics, animasi, dan cara publish game ke berbagai platform.',
                'icon' => 'fa-gamepad',
                'color' => '#A855F7', // Light Purple
                'order' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($tracks as $track) {
            Track::create($track);
        }

        $this->command->info('Tracks seeded successfully!');
    }
}
