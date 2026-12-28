<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetAdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('admin_locale');

        if (in_array($locale, config('locales.admin'), true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
