@props(['title' => null, 'description' => null, 'image' => null, 'schema' => null, 'page' => 'inner', 'index' => true])

@php
    $locales = config('locales.supported');
    $locale = app()->getLocale();
    $route = request()->route();
    $name = $route?->getName();
    $localUrl = fn (string $code) => $name
        ? route($name, [...$route->parameters(), 'locale' => $code])
        : route('home', ['locale' => $code]);
    $siteName = site_text('site.name');
    $description = Str::limit(strip_tags($description ?? site_text('home.intro')), 160);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locales[$locale]['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · '.$siteName : $siteName }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="{{ App\Support\Theme::colors()['dark'] }}">
    @if ($index)
        <link rel="canonical" href="{{ $localUrl($locale) }}">
        @foreach ($locales as $code => $info)
            <link rel="alternate" hreflang="{{ $info['hreflang'] }}" href="{{ $localUrl($code) }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ $localUrl('en') }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? $siteName }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:locale" content="{{ $locales[$locale]['og'] }}">
    @if ($image)
        <meta property="og:image" content="{{ url($image) }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <link rel="icon" href="{{ App\Support\Theme::picture('favicon') ?? asset('favicon.svg') }}">
    @if ($schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>{!! App\Support\Theme::css() !!}</style>
</head>
<body class="page-{{ $page }}">
    <a class="skip" href="#main">{{ __('site.nav.skip') }}</a>

    <header class="masthead" data-masthead>
        <a class="wordmark" href="{{ route('home') }}">
            <x-logo :name="$siteName" />
        </a>

        <button class="menu-button" type="button" aria-expanded="false" aria-controls="menu" data-menu-button>
            <span>{{ __('site.nav.menu') }}</span>
        </button>

        <div class="menu" id="menu">
            <nav aria-label="{{ __('site.nav.menu') }}">
                @foreach (['map' => 'map', 'destinations.index' => 'destinations', 'governorates.index' => 'governorates', 'experiences.index' => 'experiences', 'businesses.index' => 'businesses', 'about' => 'about', 'contact' => 'contact'] as $target => $label)
                    <a href="{{ route($target) }}" @if (Str::before($name ?? '', '.') === Str::before($target, '.')) aria-current="page" @endif>{{ __('site.nav.'.$label) }}</a>
                @endforeach
            </nav>
            <ul class="tongues" aria-label="{{ __('site.nav.language') }}">
                @foreach ($locales as $code => $info)
                    <li>
                        <a href="{{ $localUrl($code) }}" lang="{{ $code }}" hreflang="{{ $info['hreflang'] }}" title="{{ $info['name'] }}" @if ($code === $locale) aria-current="true" @endif>
                            <span class="short" aria-hidden="true">{{ $info['short'] }}</span>
                            <span class="full">{{ $info['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    @unless ($page === 'map')
        <footer class="colophon">
            <div class="kilim" aria-hidden="true"></div>
            <div class="colophon-body wrap">
                <p class="colophon-names" aria-hidden="true">
                    <span lang="kmr">Kurdistan</span> <span lang="ckb" dir="rtl">کوردستان</span>
                </p>
                <nav aria-label="{{ __('site.footer.explore') }}">
                    <a href="{{ route('map') }}">{{ __('site.nav.map') }}</a>
                    <a href="{{ route('destinations.index') }}">{{ __('site.nav.destinations') }}</a>
                    <a href="{{ route('governorates.index') }}">{{ __('site.nav.governorates') }}</a>
                    <a href="{{ route('experiences.index') }}">{{ __('site.nav.experiences') }}</a>
                    <a href="{{ route('businesses.index') }}">{{ __('site.nav.businesses') }}</a>
                    <a href="{{ route('businesses.create') }}">{{ __('site.business.add') }}</a>
                    <a href="{{ route('about') }}">{{ __('site.nav.about') }}</a>
                    <a href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
                </nav>
                <p class="colophon-small">© {{ date('Y') }} {{ $siteName }} <span>{{ __('site.footer.made') }}</span></p>
            </div>
        </footer>
    @endunless
</body>
</html>
