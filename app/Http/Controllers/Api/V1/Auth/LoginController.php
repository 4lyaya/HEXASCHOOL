<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domains\Auth\Requests\LoginRequest;
use App\Domains\Auth\Services\LoginService;
use App\Domains\User\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function __construct(
        private LoginService $loginService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $user = $this->loginService->login(
                $request->input('email'),
                $request->input('password'),
                $request->shouldRemember()
            );

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email atau password salah.'
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            Log::info('API Login successful', ['user_id' => $user->id, 'email' => $user->email]);

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user' => new UserResource($user),
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('API Login failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
