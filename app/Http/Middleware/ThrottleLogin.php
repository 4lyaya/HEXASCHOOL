<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ThrottleLogin
{
    protected int $maxAttempts = 5;
    protected int $decayMinutes = 15;

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            return $this->sendLockoutResponse($request);
        }

        $response = $next($request);

        if ($this->isLoginAttemptFailed($response)) {
            $this->incrementLoginAttempts($request);
        }

        return $response;
    }

    protected function hasTooManyLoginAttempts(Request $request): bool
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0);

        return $attempts >= $this->maxAttempts;
    }

    protected function incrementLoginAttempts(Request $request): void
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, now()->addMinutes($this->decayMinutes));
    }

    protected function sendLockoutResponse(Request $request): Response
    {
        $key = $this->throttleKey($request);
        $seconds = Cache::get($key . ':timer', $this->decayMinutes * 60);

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.'
            ]);
    }

    protected function throttleKey(Request $request): string
    {
        return 'login:' . $request->ip() . ':' . $request->input('email');
    }

    protected function isLoginAttemptFailed($response): bool
    {
        return session()->has('errors') && session('errors')->has('email');
    }
}
