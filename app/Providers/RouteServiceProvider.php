<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Rate limit untuk login - lebih ketat
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;

            // Limit per IP: 5 attempts per minute
            $ipLimit = Limit::perMinute(5)->by($request->ip());

            // Limit per email: 3 attempts per minute (cegah brute force)
            $emailLimit = Limit::perMinute(3)->by('email:' . $email);

            // Return multiple limits
            return [$ipLimit, $emailLimit];
        });

        // Rate limit untuk password reset
        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perHour(3)->by($request->ip());
        });

        // Rate limit untuk register
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        RateLimiter::for('api', function (Request $request) {
            $user = $request->user();
            $key = $user ? $user->id : $request->ip();

            return Limit::perMinute(60)->by($key);
        });

        RateLimiter::for('auth', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()), // 5 attempts per minute per IP
                Limit::perMinute(3)->by($request->input('email')), // 3 attempts per email
            ];
        });
    }
}
