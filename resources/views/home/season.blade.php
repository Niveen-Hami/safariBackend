<section class="now" data-season>
    <div class="wrap">
        <h2 data-season-title data-template="{{ str_replace(':month', '%s', site_text('home.season_title')) }}">{{ str_replace(':month', __('site.months')[$month - 1], site_text('home.season_title')) }}</h2>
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
