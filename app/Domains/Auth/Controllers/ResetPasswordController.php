<?php

namespace App\Domains\Auth\Controllers;

use App\Domains\Auth\Requests\ResetPasswordRequest;
use App\Domains\Auth\Services\PasswordResetService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    public function __construct(
        private PasswordResetService $passwordResetService
    ) {}

    public function showResetForm(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        try {
            $this->passwordResetService->resetPassword(
                $request->input('token'),
                $request->input('email'),
                $request->input('password')
            );

            return redirect()->route('login')
                ->with('status', 'Password berhasil direset. Silakan login dengan password baru.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => $e->getMessage()]);
        }
    }
}
