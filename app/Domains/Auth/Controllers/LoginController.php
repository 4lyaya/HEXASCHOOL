<?php

namespace App\Domains\Auth\Controllers;

use App\Domains\Auth\Requests\LoginRequest;
use App\Domains\Auth\Services\LoginService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        private LoginService $loginService
    ) {}

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            $user = $this->loginService->login(
                $request->input('email'),
                $request->input('password'),
                $request->shouldRemember()
            );

            if (!$user) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Email atau password salah.']);
            }

            // Redirect berdasarkan role
            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $e->getMessage()]);
        }
    }

    private function redirectBasedOnRole($user): RedirectResponse
    {
        if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->hasRole('instructor')) {
            return redirect()->intended('/instructor/dashboard');
        }

        return redirect()->intended('/student/dashboard');
    }
}
