<x-layout page="governorates" :title="__('site.governorates.title')" :description="__('site.governorates.intro')">
    <header class="opening wrap">
        <h1>{{ __('site.governorates.title') }}</h1>
        <p>{{ __('site.governorates.intro') }}</p>
    </header>

    @foreach ($governorates as $governorate)
        <section class="province" data-gov="{{ $governorate->slug }}">
            <div class="kilim" aria-hidden="true"></div>
            <a class="province-body wrap" href="{{ route('governorates.show', $governorate) }}">
                <span class="province-text">
                    <span class="gov-also" aria-hidden="true">
                        @foreach (array_keys(config('locales.supported')) as $code)
                            @continue($code === app()->getLocale())
                            <bdi lang="{{ $code }}">{{ $governorate->getTranslation('name', $code) }}</bdi>
                        @endforeach
                    </span>
                    <h2>{{ $governorate->name }}</h2>
                    <span class="province-summary">{{ $governorate->summary }}</span>
                    <span class="link">{{ __('site.governorates.open') }}</span>
                    <span class="gov-count">{{ trans_choice('site.home.places', $governorate->destinations_count) }}</span>
                </span>
                <x-photo :media="$governorate->cover()" :alt="$governorate->name" :gov="$governorate->slug" :eager="$loop->first" />
            </a>
        </section>
    @endforeach
</x-layout>
