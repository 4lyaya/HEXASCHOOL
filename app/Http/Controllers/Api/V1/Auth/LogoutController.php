<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Domains\Auth\Services\LogoutService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogoutController extends Controller
{
    public function __construct(
        private LogoutService $logoutService
    ) {}

    public function logout(Request $request): JsonResponse
    {
        try {
            // Revoke the token that was used for the request
            $request->user()->currentAccessToken()->delete();

            Log::info('API Logout successful', ['user_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil'
            ]);
        } catch (\Exception $e) {
            Log::error('API Logout failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan logout'
            ], 500);
        }
    }

    public function logoutAllDevices(Request $request): JsonResponse
    {
        try {
            // Revoke all tokens for the user
            $request->user()->tokens()->delete();

            Log::info('API Logout all devices', ['user_id' => auth()->id()]);

            return response()->json([
                'success' => true,
                'message' => 'Logout dari semua perangkat berhasil'
            ]);
        } catch (\Exception $e) {
            Log::error('API Logout all devices failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan logout'
            ], 500);
        }
    }
}
