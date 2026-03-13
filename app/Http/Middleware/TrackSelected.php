<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user->hasTrack()) {
            return redirect()->route('student.track.select')
                ->with('warning', 'Silakan pilih jalur karir terlebih dahulu untuk melanjutkan.');
        }

        return $next($request);
    }
}
