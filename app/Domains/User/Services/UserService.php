<?php

namespace App\Domains\User\Services;

use App\Domains\User\Models\User;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function createUser(array $data, int $roleId, ?int $trackId = null): User
    {
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'track_id' => $trackId,
        ];

        $user = $this->userRepository->create($userData);

        // Assign default role (Student = 4)
        $this->userRepository->assignRole($user, $roleId);

        return $user;
    }

    public function updateLastLogin(User $user, string $ip): void
    {
        $this->userRepository->update($user, [
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ]);
    }

    public function verifyCredentials(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }
}
