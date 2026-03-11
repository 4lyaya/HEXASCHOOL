<?php
// app/Providers/CacheServiceProvider.php

namespace App\Providers;

use App\Domains\Role\Models\Permission;
use App\Domains\Role\Models\Role;
use App\Domains\Track\Models\Track;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class CacheServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Clear cache ketika ada perubahan
        Role::created(function () {
            Cache::forget('roles.all');
            Cache::forget('permissions.all');
        });

        Role::updated(function () {
            Cache::forget('roles.all');
            Cache::forget('permissions.all');
        });

        Role::deleted(function () {
            Cache::forget('roles.all');
            Cache::forget('permissions.all');
        });

        Permission::created(function () {
            Cache::forget('permissions.all');
            Cache::forget('permissions.grouped');
        });

        Permission::updated(function () {
            Cache::forget('permissions.all');
            Cache::forget('permissions.grouped');
        });

        Permission::deleted(function () {
            Cache::forget('permissions.all');
            Cache::forget('permissions.grouped');
        });

        Track::created(function () {
            Cache::forget('tracks.active');
        });

        Track::updated(function () {
            Cache::forget('tracks.active');
        });

        Track::deleted(function () {
            Cache::forget('tracks.active');
        });
    }

    public function register(): void
    {
        //
    }
}
