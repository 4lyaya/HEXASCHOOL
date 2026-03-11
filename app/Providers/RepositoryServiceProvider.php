<?php

namespace App\Providers;

use App\Domains\Auth\Repositories\AuthRepository;
use App\Domains\Auth\Repositories\Contracts\AuthRepositoryInterface;
use App\Domains\Role\Repositories\Contracts\PermissionRepositoryInterface;
use App\Domains\Role\Repositories\Contracts\RoleRepositoryInterface;
use App\Domains\Role\Repositories\PermissionRepository;
use App\Domains\Role\Repositories\RoleRepository;
use App\Domains\Track\Repositories\Contracts\TrackRepositoryInterface;
use App\Domains\Track\Repositories\TrackRepository;
use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use App\Domains\User\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        // Auth
        AuthRepositoryInterface::class => AuthRepository::class,

        // User
        UserRepositoryInterface::class => UserRepository::class,

        // Role
        RoleRepositoryInterface::class => RoleRepository::class,
        PermissionRepositoryInterface::class => PermissionRepository::class,

        // Track
        TrackRepositoryInterface::class => TrackRepository::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
