<?php
// app/Http/Controllers/TrackController.php

namespace App\Http\Controllers;

use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    public function __construct(
        private TrackRepositoryInterface $trackRepository,
        private UserRepositoryInterface $userRepository
    ) {}

    public function select(): View
    {
        $tracks = $this->trackRepository->getAllActive();

        return view('tracks.select', compact('tracks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'track_id' => ['required', 'exists:tracks,id,is_active,1'],
        ]);

        $user = auth()->user();

        $this->userRepository->update($user, [
            'track_id' => $request->track_id,
            'track_selected_at' => now(),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Selamat! Anda telah memilih jalur karir ' . $user->track->name);
    }
}
