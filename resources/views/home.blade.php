@php
    $hour = now('Asia/Baghdad')->hour;
    $sky = match (true) {
        $hour >= 5 && $hour < 8 => 'dawn',
        $hour >= 8 && $hour < 16 => 'day',
        $hour >= 16 && $hour < 19 => 'dusk',
        default => 'night',
    };
@endphp

<x-layout page="home" :schema="['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => __('site.footer.site'), 'url' => route('home'), 'inLanguage' => app()->getLocale()]">

    <section class="panorama sky-{{ $sky }}" data-panorama>
        <div class="sky" aria-hidden="true">
            <div class="stars"></div>
            <div class="orb"></div>
        </div>
        @if ($banner = site_text('home.banner'))
            <img class="panorama-banner" src="{{ Storage::disk('public')->url($banner) }}" alt="">
        @else
            @include('partials.ridges')
        @endif
        <div class="panorama-text wrap">
            <h1>{{ site_text('home.title') }}</h1>
            <div class="panorama-side">
                <p>{{ site_text('home.intro') }}</p>
                <p class="panorama-go">
                    <a class="button" href="{{ route('map') }}">{{ __('site.home.to_map') }}</a>
                    <a class="link" href="{{ route('destinations.index') }}">{{ __('site.home.to_list') }}</a>
                </p>
            </div>
        </div>
        <p class="panorama-clock" data-clock data-phases="{{ json_encode(Arr::only(__('site.sky'), ['night', 'dawn', 'day', 'dusk'])) }}">
            {{ __('site.sky.local', ['time' => now('Asia/Baghdad')->format('H:i')]) }}, {{ __('site.sky.'.$sky) }}
        </p>
    </section>
    <div class="kilim" aria-hidden="true"></div>

    <section class="heading-to wrap" data-pairs>
        <div class="heading-to-list">
            <h2>{{ __('site.home.pick_title') }}</h2>
            <p class="quiet">{{ __('site.home.pick_text') }}</p>
            <ul>
                @foreach ($governorates as $governorate)
                    <li data-gov="{{ $governorate->slug }}">
                        <a href="{{ route('governorates.show', $governorate) }}" data-pair="{{ $governorate->slug }}">
                            <span class="gov-name">{{ $governorate->name }}</span>
                            <span class="gov-count">{{ trans_choice('site.home.places', $governorate->destinations_count) }}</span>
                            <span class="gov-also" aria-hidden="true">
                                @foreach (array_keys(config('locales.supported')) as $code)
                                    @continue($code === app()->getLocale())
                                    <bdi lang="{{ $code }}">{{ $governorate->getTranslation('name', $code) }}</bdi>
                                @endforeach
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <figure class="heading-to-map">
            <x-region-map :governorates="$governorates" :places="$places" />
            <figcaption>{{ __('site.home.map_note') }}</figcaption>
        </figure>
    </section>

    <section class="now" data-season>
        <div class="wrap">
            <h2 data-season-title data-template="{{ __('site.home.season_title', ['month' => '%s']) }}">{{ __('site.home.season_title', ['month' => __('site.months')[$month - 1]]) }}</h2>
            <div class="months" role="group" aria-label="{{ __('site.place.months') }}">
                @foreach (__('site.months') as $i => $label)
                    <button type="button" data-month="{{ $i + 1 }}" aria-pressed="{{ $i + 1 === $month ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
            <ul class="now-list">
                @foreach ($places as $place)
                    <li data-months="{{ json_encode($place->season_months ?? []) }}" data-gov="{{ $place->governorate->slug }}" @if (! in_array($month, $place->season_months ?? [])) hidden @endif>
                        <a href="{{ route('destinations.show', $place) }}">
                            <x-photo :media="$place->cover()" :alt="$place->name" :gov="$place->governorate->slug" />
                            <strong>{{ $place->name }}</strong>
                            <span>{{ $place->governorate->name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="now-empty" data-season-empty @if ($places->contains(fn ($place) => in_array($month, $place->season_months ?? []))) hidden @endif>{{ __('site.home.season_empty') }}</p>
        </div>
    </section>

    @if ($picks->isNotEmpty())
        <section class="picks wrap">
            <header>
                <h2>{{ __('site.home.picks_title') }}</h2>
                <p>{{ site_text('home.region') }}</p>
            </header>
            @foreach ($picks as $place)
                <x-place :destination="$place" :class="'pick-'.($loop->iteration)" />
            @endforeach
            <a class="link picks-all" href="{{ route('destinations.index') }}">{{ __('site.home.picks_all') }}</a>
        </section>
    @endif

    @if ($experiences->isNotEmpty())
        <section class="ways">
            <div class="wrap">
                <h2>{{ __('site.home.ways_title') }}</h2>
                <ol>
                    @foreach ($experiences as $experience)
                        <li>
                            <a href="{{ route('experiences.show', $experience) }}">
                                <span class="way-title">{{ $experience->title }}</span>
                                <span class="way-text">{{ $experience->summary }}</span>
                                <span class="way-time">{{ __('site.place.hours_n', ['n' => $experience->duration_hours]) }}</span>
                                <x-photo :media="$experience->cover()" alt="" />
                            </a>
                        </li>
                    @endforeach
                </ol>
                <a class="link" href="{{ route('experiences.index') }}">{{ __('site.home.ways_all') }}</a>
            </div>
        </section>
    @endif

    <section class="soon wrap" id="app">
        <h2>{{ site_text('app.title') }}</h2>
        <p>{{ site_text('app.text') }}</p>
    </section>
</x-layout>
