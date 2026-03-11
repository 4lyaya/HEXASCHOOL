<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Domains\User\Models\User;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private RoleRepositoryInterface $roleRepository,
        private TrackRepositoryInterface $trackRepository
    ) {}

    /**
     * Display a listing of users.
     */
    public function index(Request $request): View
    {
        $query = User::with(['roles', 'track']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->has('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('slug', $request->role);
            });
        }

        // Filter by track
        if ($request->has('track')) {
            $query->where('track_id', $request->track);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        $roles = $this->roleRepository->getAll();
        $tracks = $this->trackRepository->getAllActive();

        return view('admin.users.index', compact('users', 'roles', 'tracks'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): View
    {
        $roles = $this->roleRepository->getAll();
        $tracks = $this->trackRepository->getAllActive();

        return view('admin.users.create', compact('roles', 'tracks'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): View
    {
        $roles = $this->roleRepository->getAll();
        $tracks = $this->trackRepository->getAllActive();
        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'tracks', 'userRoles'));
    }
}
