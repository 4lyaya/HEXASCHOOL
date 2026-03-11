<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (auth()->check() && $this->shouldLog($request)) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => $this->getAction($request),
                'model_type' => $request->route()->getController() ?? null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
            ]);
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        $excludedMethods = ['GET', 'OPTIONS'];
        $excludedPaths = ['livewire/*', 'telescope/*', 'horizon/*'];

        if (in_array($request->method(), $excludedMethods)) {
            return false;
        }

        foreach ($excludedPaths as $path) {
            if ($request->is($path)) {
                return false;
            }
        }

        return true;
    }

    private function getAction(Request $request): string
    {
        $route = $request->route();
        if ($route) {
            $action = $route->getActionName();
            return class_basename($action);
        }

        return $request->method();
    }
}
