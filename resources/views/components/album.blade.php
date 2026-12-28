@props(['media', 'name'])

@php
    $photos = $media->where('kind', 'image')->values();
    $clips = $media->where('kind', '!=', 'image')->values();
@endphp

@if ($photos->count() > 1 || $clips->isNotEmpty())
    <section class="album wrap" data-album aria-label="{{ __('site.place.gallery') }}">
        @foreach ($photos as $photo)
            <a href="{{ $photo->src() }}" data-photo data-caption="{{ $photo->credit ? '© '.$photo->credit : $photo->alt }}" aria-label="{{ __('site.place.open_photo') }}">
                <x-photo :media="$photo" :alt="$name" />
            </a>
        @endforeach
        @foreach ($clips as $clip)
            @if ($clip->youtubeId())
                <button type="button" class="clip" data-youtube="{{ $clip->youtubeId() }}">
                    <img src="https://i.ytimg.com/vi/{{ $clip->youtubeId() }}/hqdefault.jpg" alt="{{ $clip->alt ?: $name }}" loading="lazy" width="480" height="360">
                    <span>{{ __('site.place.play') }}</span>
                </button>
            @elseif ($clip->path)
                <video controls preload="metadata" src="{{ $clip->src() }}" aria-label="{{ $clip->alt ?: $name }}"></video>
            @endif
        @endforeach
    </section>
    <x-viewer />
@endif
