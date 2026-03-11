<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RateLimitLogin
{
    protected $maxAttempts = 5;
    protected $decayMinutes = 1;

    public function handle(Request $request, Closure $next): Response
    {
        $key = $this->throttleKey($request);

        if (Cache::has($key)) {
            $attempts = Cache::get($key) + 1;

            if ($attempts > $this->maxAttempts) {
                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam ' . $this->decayMinutes . ' menit.']);
            }

            Cache::increment($key);
        } else {
            Cache::put($key, 1, now()->addMinutes($this->decayMinutes));
        }

        return $next($request);
    }

    protected function throttleKey(Request $request): string
    {
        return 'login:' . $request->ip();
    }
}
