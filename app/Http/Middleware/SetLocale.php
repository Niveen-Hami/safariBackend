<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (! array_key_exists((string) $locale, config('locales.supported'))) {
            $locale = config('app.fallback_locale');
        }

        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        // Controllers only care about what comes after the language.
        $request->route()?->forgetParameter('locale');

        return $next($request);
    }
}
