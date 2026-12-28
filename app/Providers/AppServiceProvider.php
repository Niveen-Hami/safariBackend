<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // SetLocale replaces this on public pages; the admin panel and queued work rely on it.
        URL::defaults(['locale' => config('app.fallback_locale')]);
    }
}
