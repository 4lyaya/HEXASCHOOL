<?php
// tests/Feature/Api/AuthTest.php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Domains\User\Models\User;
use App\Domains\Role\Models\Role;
use App\Domains\Track\Models\Track;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class AuthTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed data yang diperlukan
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\TrackSeeder::class);

        // Setup sanctum
        $this->withoutExceptionHandling(); // Untuk debugging
    }

    public function test_user_can_register()
    {
        $track = Track::first();
        $this->assertNotNull($track, 'Track harus ada');

        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'track_id' => $track->id,
            'terms' => true
        ];

        $response = $this->postJson('/api/v1/auth/register', $userData);

        // Debug kalau gagal
        if ($response->status() !== 201) {
            dump($response->json());
        }

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'username'
                    ],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'username' => 'testuser'
        ]);
    }

    public function test_user_can_login()
    {
        // Buat user dulu
        $track = Track::first();
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Password123!'),
            'track_id' => $track->id,
        ]);

        // Assign role student
        $studentRole = Role::where('slug', 'student')->first();
        $user->roles()->attach($studentRole->id, ['assigned_at' => now()]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'login@example.com',
            'password' => 'Password123!'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user',
                    'token'
                ]
            ]);
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(401);
    }

    public function test_user_can_logout()
    {
        // Buat user & login
        $track = Track::first();
        $user = User::factory()->create([
            'track_id' => $track->id,
        ]);

        $studentRole = Role::where('slug', 'student')->first();
        $user->roles()->attach($studentRole->id, ['assigned_at' => now()]);

        $token = $user->createToken('auth_token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/v1/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);
    }
}
