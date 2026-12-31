<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $queryLocale = $request->query('lang') ?: $request->query('locale');
        if (in_array($queryLocale, ['ar', 'en'], true)) {
            $locale = $queryLocale;
            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
            Cookie::queue('locale', $locale, 60 * 24 * 365);
        } else {
            $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;
            $cookieLocale = $request->cookie('locale');
            $locale = in_array($sessionLocale, ['ar', 'en'], true) ? $sessionLocale : $cookieLocale;
        }

        App::setLocale(in_array($locale, ['ar', 'en'], true) ? $locale : config('app.locale', 'ar'));

        return $next($request);
    }
}
