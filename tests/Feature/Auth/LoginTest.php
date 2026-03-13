<?php
// tests/Feature/Auth/LoginTest.php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Domains\User\Models\User;
use App\Domains\Role\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->seed(\Database\Seeders\TrackSeeder::class);
    }

    public function test_user_can_view_login_form()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    public function test_user_cannot_view_login_form_when_authenticated()
    {
        // Buat user
        $user = User::factory()->create();

        // Assign role
        $role = Role::where('slug', 'student')->first();
        $user->roles()->attach($role->id, ['assigned_at' => now()]);

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/student/dashboard');
    }

    public function test_user_can_login_with_valid_credentials()
    {
        // Buat user
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Assign role
        $role = Role::where('slug', 'student')->first();
        $user->roles()->attach($role->id, ['assigned_at' => now()]);

        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/student/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password()
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
