<?php
// app/Http/Middleware/ApiRateLimit.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ApiRateLimit
{
    protected $maxAttempts = 60; // 60 requests
    protected $decayMinutes = 1; // per minute

    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing')) {
            return $next($request);
        }

        $key = $this->resolveRequestSignature($request);

        $attempts = Cache::get($key, 0) + 1;

        if ($attempts > $this->maxAttempts) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
                'retry_after' => $this->decayMinutes * 60
            ], 429);
        }

        Cache::put($key, $attempts, now()->addMinutes($this->decayMinutes));

        $response = $next($request);

        // Add rate limit headers
        $response->headers->set('X-RateLimit-Limit', $this->maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', $this->maxAttempts - $attempts);

        return $response;
    }

    protected function resolveRequestSignature(Request $request): string
    {
        $user = $request->user();
        $signature = $user ? $user->id : $request->ip();

        return sha1(implode('|', [
            $signature,
            $request->path(),
            $request->method()
        ]));
    }
}
