<?php

namespace App\Domains\User\Services;

use App\Domains\User\Models\User;
use App\Domains\User\Events\UserProfileUpdated;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Event;

class ProfileService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function getProfile(User $user): User
    {
        return $user->load(['roles', 'track']);
    }

    public function updateProfile(User $user, array $data): User
    {
        $oldData = $user->only(array_keys($data));

        $updated = $this->userRepository->update($user, $data);

        if ($updated) {
            Event::dispatch(new UserProfileUpdated(
                $user,
                $oldData,
                $data
            ));
        }

        return $user->fresh();
    }

    public function updateAvatar(User $user, UploadedFile $avatar): User
    {
        // Delete old avatar
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Upload new avatar
        $path = $avatar->store('avatars', 'public');

        $oldData = ['avatar' => $user->avatar];
        $newData = ['avatar' => $path];

        $this->userRepository->update($user, ['avatar' => $path]);

        Event::dispatch(new UserProfileUpdated($user, $oldData, $newData));

        return $user->fresh();
    }

    public function deleteAvatar(User $user): User
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);

            $oldData = ['avatar' => $user->avatar];
            $newData = ['avatar' => null];

            $this->userRepository->update($user, ['avatar' => null]);

            Event::dispatch(new UserProfileUpdated($user, $oldData, $newData));
        }

        return $user->fresh();
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword): bool
    {
        if (!Hash::check($currentPassword, $user->password)) {
            throw new \Exception('Current password is incorrect');
        }

        return $this->userRepository->update($user, [
            'password' => Hash::make($newPassword)
        ]);
    }

    public function updateSettings(User $user, array $settings): bool
    {
        $oldData = ['settings' => $user->settings];
        $newData = ['settings' => $settings];

        $updated = $this->userRepository->update($user, [
            'settings' => $settings
        ]);

        if ($updated) {
            Event::dispatch(new UserProfileUpdated($user, $oldData, $newData));
        }

        return $updated;
    }

    public function getActivityLog(User $user, int $limit = 50)
    {
        return $user->activities()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getStatistics(User $user): array
    {
        return [
            'total_courses' => $user->enrollments()->count(),
            'completed_courses' => $user->enrollments()
                ->where('status', 'completed')
                ->count(),
            'in_progress_courses' => $user->enrollments()
                ->where('status', 'active')
                ->count(),
            'total_lessons_completed' => $user->lessonProgress()
                ->where('status', 'completed')
                ->count(),
            'certificates_earned' => $user->certificates()->count(),
            'discussions_created' => $user->discussions()->count(),
            'replies_posted' => $user->replies()->count(),
            'last_login' => $user->last_login_at,
            'member_since' => $user->created_at,
        ];
    }
}
