<?php

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Events\UserRegistered;
use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Domains\User\Models\User;
use App\Domains\User\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

class RegisterService
{
    public function __construct(
        private UserService $userService,
        private RoleRepositoryInterface $roleRepository,
        private TrackRepositoryInterface $trackRepository
    ) {}

    public function register(array $data): User
    {
        // Validasi track
        $track = $this->trackRepository->findById($data['track_id']);

        if (!$track || !$track->is_active) {
            throw new \Exception('Jalur karir tidak tersedia.');
        }

        // Get default role (Student)
        $studentRole = $this->roleRepository->findBySlug('student');

        if (!$studentRole) {
            throw new \Exception('Default role tidak ditemukan.');
        }

        // Create user
        $user = $this->userService->createUser($data, $studentRole->id, $data['track_id']);

        // Auto login
        Auth::login($user);

        // Fire event
        Event::dispatch(new UserRegistered($user));

        return $user;
    }
}
