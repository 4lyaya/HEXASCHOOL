<?php
// database/factories/UserFactory.php

namespace Database\Factories;

use App\Domains\Track\Models\Track;
use App\Domains\User\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $tracks = Track::pluck('id')->toArray();
        $gender = $this->faker->randomElement(['male', 'female', 'other']);

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'username' => $this->faker->unique()->userName(),
            'password' => Hash::make('password'),
            'avatar' => null,
            'bio' => $this->faker->optional()->paragraph(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'date_of_birth' => $this->faker->optional()->dateTimeBetween('-30 years', '-10 years'),
            'school_name' => $this->faker->optional()->company(),
            'gender' => $gender,
            'track_id' => $this->faker->optional(0.8)->randomElement($tracks), // 80% punya track
            'track_selected_at' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'is_active' => $this->faker->boolean(90), // 90% aktif
            'email_verified_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'last_login_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'last_login_ip' => $this->faker->optional()->ipv4(),
            'remember_token' => Str::random(10),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function withTrack(?int $trackId = null): static
    {
        return $this->state(function (array $attributes) use ($trackId) {
            if ($trackId) {
                $track = Track::find($trackId);
            } else {
                $track = Track::inRandomOrder()->first();
            }

            return [
                'track_id' => $track->id,
                'track_selected_at' => now(),
            ];
        });
    }

    public function superAdmin(): static
    {
        return $this->afterCreating(function (User $user) {
            $role = \App\Domains\Role\Models\Role::where('slug', 'super-admin')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id => [
                    'assigned_at' => now(),
                ]]);
            }
        });
    }

    public function admin(): static
    {
        return $this->afterCreating(function (User $user) {
            $role = \App\Domains\Role\Models\Role::where('slug', 'admin')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id => [
                    'assigned_at' => now(),
                ]]);
            }
        });
    }

    public function instructor(): static
    {
        return $this->afterCreating(function (User $user) {
            $role = \App\Domains\Role\Models\Role::where('slug', 'instructor')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id => [
                    'assigned_at' => now(),
                ]]);
            }
        });
    }

    public function student(): static
    {
        return $this->afterCreating(function (User $user) {
            $role = \App\Domains\Role\Models\Role::where('slug', 'student')->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id => [
                    'assigned_at' => now(),
                ]]);
            }
        });
    }
}
