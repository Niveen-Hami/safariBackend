@props(['media' => null, 'alt' => '', 'gov' => null, 'full' => false, 'eager' => false])

@if ($media)
    <img
        {{ $attributes->class('photo') }}
        src="{{ $full ? $media->src() : $media->thumb() }}"
        alt="{{ $media->alt ?: $alt }}"
        @if ($media->width) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        @if ($eager) fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
    >
@else
    {{-- No photograph yet: show the governorate's weaving instead of a grey box. --}}
    <span {{ $attributes->class('photo photo-woven') }} data-gov="{{ $gov }}" role="img" aria-label="{{ $alt }}"></span>
@endif
