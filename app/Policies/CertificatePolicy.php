<?php

namespace App\Policies;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Certificate;

class CertificatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Certificate $certificate): bool
    {
        return $user->id === $certificate->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function update(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, Certificate $certificate): bool
    {
        return true; // Public can verify certificates
    }

    public function download(User $user, Certificate $certificate): bool
    {
        return $user->id === $certificate->user_id || $user->isAdmin();
    }
}
