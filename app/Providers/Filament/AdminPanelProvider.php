<?php

namespace App\Providers\Filament;

use App\Http\Middleware\SetAdminLocale;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            ->brandName(fn () => site_text('site.name'))
            ->favicon(asset('favicon.svg'))
            ->colors(['primary' => Color::hex('#176b64'), 'danger' => Color::hex('#a63a26')])
            ->navigationGroups([
                NavigationGroup::make(fn () => __('admin.groups.guide')),
                NavigationGroup::make(fn () => __('admin.groups.visitors')),
                NavigationGroup::make(fn () => __('admin.groups.lists')),
                NavigationGroup::make(fn () => __('admin.groups.site')),
            ])
            ->userMenuItems(array_map(
                fn (string $locale) => Action::make('locale-'.$locale)
                    ->label(config("locales.supported.$locale.name"))
                    ->icon(Heroicon::OutlinedLanguage)
                    ->url(fn () => route('admin.language', $locale))
                    ->hidden(fn () => app()->getLocale() === $locale),
                config('locales.admin'),
            ))
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => Blade::render("@vite('resources/js/admin.js')"),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->pages([Dashboard::class])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->middleware([SetAdminLocale::class], isPersistent: true)
            ->authMiddleware([Authenticate::class]);
    }
}
