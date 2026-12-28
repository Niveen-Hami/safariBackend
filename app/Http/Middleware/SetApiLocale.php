<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('locales.supported'));
        $asked = $request->query('lang');

        app()->setLocale(in_array($asked, $supported, true) ? $asked : $request->getPreferredLanguage($supported));

        return $next($request)->header('Content-Language', app()->getLocale());
    }
}
