<?php

namespace App\Policies;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Course;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Course $course): bool
    {
        if ($course->is_published) {
            return true;
        }

        return $user->isAdmin() || $user->id === $course->instructor_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isAdmin() || $user->id === $course->instructor_id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    public function publish(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    public function unpublish(User $user, Course $course): bool
    {
        return $user->isAdmin();
    }

    public function enroll(User $user, Course $course): bool
    {
        if (!$course->is_published) {
            return false;
        }

        return !$course->isUserEnrolled($user->id);
    }
}
