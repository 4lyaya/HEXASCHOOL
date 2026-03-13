<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = ['en', 'id'];

        // Check session
        if (Session::has('locale') && in_array(Session::get('locale'), $availableLocales)) {
            App::setLocale(Session::get('locale'));
        }
        // Check user preference
        elseif (auth()->check() && auth()->user()->locale) {
            App::setLocale(auth()->user()->locale);
            Session::put('locale', auth()->user()->locale);
        }
        // Check Accept-Language header
        else {
            $locale = $request->getPreferredLanguage($availableLocales);
            App::setLocale($locale);
        }

        return $next($request);
    }
}
