<?php

namespace App\Policies;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Enrollment;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id ||
            $user->isAdmin() ||
            $user->id === $enrollment->course->instructor_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->isAdmin();
    }

    public function delete(User $user, Enrollment $enrollment): bool
    {
        return $user->isAdmin();
    }

    public function complete(User $user, Enrollment $enrollment): bool
    {
        return $user->id === $enrollment->user_id || $user->isAdmin();
    }

    public function issueCertificate(User $user, Enrollment $enrollment): bool
    {
        return $user->isAdmin() || $user->id === $enrollment->course->instructor_id;
    }
}
