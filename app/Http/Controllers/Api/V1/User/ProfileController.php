<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load(['roles', 'track']);

        return response()->json([
            'success' => true,
            'data' => new UserResource($user)
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'username' => ['sometimes', 'nullable', 'string', 'max:50', 'alpha_dash', 'unique:users,username,' . $user->id],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'bio' => ['sometimes', 'nullable', 'string', 'max:500'],
            'school_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'date_of_birth' => ['sometimes', 'nullable', 'date', 'before:today'],
            'gender' => ['sometimes', 'nullable', 'in:male,female,other'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['name', 'email', 'username', 'phone', 'bio', 'school_name', 'date_of_birth', 'gender']);

        $this->userRepository->update($user, $data);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => new UserResource($user->fresh())
        ]);
    }

    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048']
        ]);

        $user = $request->user();

        // Delete old avatar
        if ($user->avatar) {
            \Storage::disk('public')->delete($user->avatar);
        }

        // Upload new avatar
        $path = $request->file('avatar')->store('avatars', 'public');

        $this->userRepository->update($user, ['avatar' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar berhasil diperbarui',
            'data' => [
                'avatar_url' => $user->fresh()->avatar_url
            ]
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini salah'
            ], 400);
        }

        $this->userRepository->update($user, [
            'password' => Hash::make($request->new_password)
        ]);

        // Optionally revoke all tokens except current
        if ($request->boolean('logout_others')) {
            $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah'
        ]);
    }

    public function deleteAvatar(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->avatar) {
            \Storage::disk('public')->delete($user->avatar);
            $this->userRepository->update($user, ['avatar' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Avatar berhasil dihapus',
            'data' => [
                'avatar_url' => $user->fresh()->avatar_url
            ]
        ]);
    }
}
