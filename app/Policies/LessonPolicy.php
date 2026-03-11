<?php

namespace App\Policies;

use App\Domains\User\Models\User;
use App\Domains\Course\Models\Lesson;

class LessonPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Lesson $lesson): bool
    {
        if ($lesson->is_published) {
            return true;
        }

        return $user->isAdmin() || $user->id === $lesson->course->instructor_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    public function update(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || $user->id === $lesson->course->instructor_id;
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        return $user->isAdmin() || $user->id === $lesson->course->instructor_id;
    }

    public function complete(User $user, Lesson $lesson): bool
    {
        return $lesson->course->isUserEnrolled($user->id);
    }
}
