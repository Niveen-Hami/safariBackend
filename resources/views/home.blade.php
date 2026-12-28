@php
    $hour = now('Asia/Baghdad')->hour;
    $sky = match (true) {
        $hour >= 5 && $hour < 8 => 'dawn',
        $hour >= 8 && $hour < 16 => 'day',
        $hour >= 16 && $hour < 19 => 'dusk',
        default => 'night',
    };
@endphp

<x-layout page="home" :schema="['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => site_text('site.name'), 'url' => route('home'), 'inLanguage' => app()->getLocale()]">

    <section class="panorama sky-{{ $sky }}" data-panorama>
        <div class="sky" aria-hidden="true">
            <div class="stars"></div>
            <div class="orb"></div>
        </div>
        @if ($banner = App\Support\Theme::picture('banner'))
            <picture>
                @if ($small = App\Support\Theme::picture('banner_mobile'))
                    <source media="(max-width: 52rem)" srcset="{{ $small }}">
                @endif
                <img class="panorama-banner" src="{{ $banner }}" alt="" fetchpriority="high">
            </picture>
            <div class="panorama-shade" style="--shade: {{ (int) $hero['shade'] }}%"></div>
        @else
            @include('partials.ridges')
        @endif
        <div class="panorama-text wrap">
            <h1>{{ site_text('home.title') }}</h1>
            <div class="panorama-side">
                <p>{{ site_text('home.intro') }}</p>
                <p class="panorama-go">
                    <a class="button" href="{{ route(config('theme.targets.'.$hero['button'])) }}">{{ site_text('home.button') }}</a>
                    @if ($hero['link'])
                        <a class="link" href="{{ route(config('theme.targets.'.$hero['link'])) }}">{{ site_text('home.link') }}</a>
                    @endif
                </p>
            </div>
        </div>
        @if ($hero['clock'])
            <p class="panorama-clock" data-clock data-phases="{{ json_encode(Arr::only(__('site.sky'), ['night', 'dawn', 'day', 'dusk'])) }}">
                {{ __('site.sky.local', ['time' => now('Asia/Baghdad')->format('H:i')]) }}, {{ __('site.sky.'.$sky) }}
            </p>
        @endif
    </section>
    <div class="kilim" aria-hidden="true"></div>

    @foreach ($sections as $section)
        @include('home.'.$section)
    @endforeach
</x-layout>
