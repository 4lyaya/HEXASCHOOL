<?php

namespace App\Domains\Auth\Controllers;

use App\Domains\Auth\Requests\RegisterRequest;
use App\Domains\Auth\Services\RegisterService;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function __construct(
        private RegisterService $registerService,
        private TrackRepositoryInterface $trackRepository
    ) {}

    public function showRegistrationForm(): View
    {
        $tracks = $this->trackRepository->getAllActive();

        return view('auth.register', compact('tracks'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = $this->registerService->register($request->getUserData());

            return redirect()->route('student.dashboard')
                ->with('success', 'Selamat datang di HEXASCHOOL! Akun Anda berhasil dibuat.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}
