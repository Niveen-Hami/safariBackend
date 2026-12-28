@props(['place', 'points', 'url', 'qr', 'onMap' => null])

@if ($place->hasCoordinates())
    <section class="whereabouts">
        <x-mini-map :points="$points" :label="__('site.place.where')" />
        <div class="whereabouts-text">
            <h2>{{ __('site.place.where') }}</h2>
            <p>{{ $place->address ?: $place->governorate->name }}</p>
            <p class="coordinates" dir="ltr">{{ number_format($place->latitude, 4) }}° N, {{ number_format($place->longitude, 4) }}° E</p>
            @if ($onMap) <p><a class="link" href="{{ $onMap }}">{{ __('site.place.on_map') }}</a></p> @endif
            <div class="pass-on">
                <div class="qr" aria-hidden="true">{!! $qr !!}</div>
                <div>
                    <p>{{ __('site.place.qr') }}</p>
                    <a class="link" href="https://wa.me/?text={{ rawurlencode($place->name.' '.$url) }}" rel="noopener" target="_blank">{{ __('site.place.whatsapp') }}</a>
                    <button class="link" type="button" data-share="{{ $url }}" data-title="{{ $place->name }}" data-done="{{ __('site.place.copied') }}">{{ __('site.place.share') }}</button>
                </div>
            </div>
        </div>
    </section>
@endif
