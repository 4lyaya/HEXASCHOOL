<?php
// app/Http/Controllers/Admin/TrackController.php

namespace App\Http\Controllers\Admin;

use App\Domains\Track\Models\Track;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    public function __construct(
        private TrackRepositoryInterface $trackRepository
    ) {}

    /**
     * Display a listing of tracks.
     */
    public function index(): View
    {
        $tracks = $this->trackRepository->getAllOrdered();

        return view('admin.tracks.index', compact('tracks'));
    }

    /**
     * Show the form for creating a new track.
     */
    public function create(): View
    {
        return view('admin.tracks.create');
    }

    /**
     * Store a newly created track in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tracks,slug',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'color' => 'required|string|max:20',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        Track::create($validated);

        return redirect()->route('admin.tracks.index')
            ->with('success', 'Track berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified track.
     */
    public function edit(Track $track): View
    {
        return view('admin.tracks.edit', compact('track'));
    }

    /**
     * Update the specified track in storage.
     */
    public function update(Request $request, Track $track): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'color' => 'required|string|max:20',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $track->update($validated);

        return redirect()->route('admin.tracks.index')
            ->with('success', 'Track berhasil diupdate.');
    }

    /**
     * Remove the specified track from storage.
     */
    public function destroy(Track $track): RedirectResponse
    {
        // Cek apakah track masih digunakan
        if ($track->users()->count() > 0) {
            return back()->with('error', 'Track masih digunakan oleh ' . $track->users()->count() . ' user.');
        }

        $track->delete();

        return redirect()->route('admin.tracks.index')
            ->with('success', 'Track berhasil dihapus.');
    }
}
