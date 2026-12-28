<section class="heading-to wrap" data-pairs>
    <div class="heading-to-list">
        <h2>{{ site_text('home.map_title') }}</h2>
        <p class="quiet">{{ site_text('home.map_text') }}</p>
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
