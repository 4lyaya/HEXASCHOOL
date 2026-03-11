<?php

namespace App\Policies;

use App\Domains\User\Models\User;
use App\Domains\Discussion\Models\Discussion;

class DiscussionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Discussion $discussion): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Discussion $discussion): bool
    {
        return $user->id === $discussion->user_id || $user->isAdmin() || $user->isInstructor();
    }

    public function delete(User $user, Discussion $discussion): bool
    {
        return $user->id === $discussion->user_id || $user->isAdmin() || $user->isInstructor();
    }

    public function pin(User $user, Discussion $discussion): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function lock(User $user, Discussion $discussion): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function vote(User $user, Discussion $discussion): bool
    {
        return true;
    }
}
