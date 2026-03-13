<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        $duration = round((microtime(true) - $startTime) * 1000, 2);

        if ($this->shouldLog($request)) {
            Log::channel('request')->info('Request Log', [
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_id' => auth()->id(),
                'user_agent' => $request->userAgent(),
                'duration_ms' => $duration,
                'status_code' => $response->getStatusCode(),
                'memory_usage' => round(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB',
            ]);
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        // Don't log in test environment
        if (app()->environment('testing')) {
            return false;
        }

        // Don't log specific paths
        $excludedPaths = [
            'livewire/*',
            'telescope/*',
            'horizon/*',
            'api/health',
        ];

        foreach ($excludedPaths as $path) {
            if ($request->is($path)) {
                return false;
            }
        }

        // Only log in production or if debug mode is on
        return app()->environment('production') || config('app.debug');
    }
}
