<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (auth()->guard($guard)->check()) {
                $user = auth()->user();

                // Redirect sesuai role
                if ($user->hasRole('super-admin') || $user->hasRole('admin')) {
                    return redirect('/admin/dashboard');
                }

                if ($user->hasRole('instructor')) {
                    return redirect('/instructor/dashboard');
                }

                return redirect('/student/dashboard');
            }
        }

        return $next($request);
    }
}
