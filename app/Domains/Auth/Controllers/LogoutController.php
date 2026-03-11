<?php

namespace App\Domains\Auth\Controllers;

use App\Domains\Auth\Services\LogoutService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __construct(
        private LogoutService $logoutService
    ) {}

    public function logout(Request $request): RedirectResponse
    {
        $this->logoutService->logout();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
