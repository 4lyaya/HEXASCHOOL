<?php
// tests/Feature/Auth/RegistrationTest.php

namespace Tests\Feature\Auth;

use App\Domains\Track\Models\Track;
use App\Domains\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed data
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\TrackSeeder::class);
    }

    public function test_user_can_view_registration_form(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
        $response->assertViewHas('tracks');
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $track = Track::first();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'track_id' => $track->id,
            'terms' => true,
        ]);

        $response->assertRedirect('/student/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'username' => 'testuser',
            'name' => 'Test User',
            'track_id' => $track->id,
        ]);
    }

    public function test_user_cannot_register_with_existing_email(): void
    {
        $track = Track::first();

        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'existing@example.com',
            'username' => 'testuser',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'track_id' => $track->id,
            'terms' => true,
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_user_cannot_register_with_weak_password(): void
    {
        $track = Track::first();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => 'password',
            'password_confirmation' => 'password',
            'track_id' => $track->id,
            'terms' => true,
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_user_cannot_register_without_accepting_terms(): void
    {
        $track = Track::first();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'track_id' => $track->id,
            'terms' => false,
        ]);

        $response->assertSessionHasErrors('terms');
    }
}
