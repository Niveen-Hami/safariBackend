@props(['destination', 'as' => 'h3', 'eager' => false])

<article {{ $attributes->class('place') }} data-gov="{{ $destination->governorate->slug }}">
    <a href="{{ route('destinations.show', $destination) }}">
        <span class="place-photo">
            <x-photo :media="$destination->cover()" :alt="$destination->name" :gov="$destination->governorate->slug" :eager="$eager" />
            <x-notice :notice="$destination->currentNotice" />
        </span>
        <{{ $as }} class="place-name">{{ $destination->name }}</{{ $as }}>
        <span class="place-meta">{{ $destination->governorate->name }}@if ($destination->categories->isNotEmpty())<i></i>{{ $destination->categories->first()->name }}@endif @if ($destination->km)<i></i>{{ __('site.map.away', ['km' => round($destination->km)]) }}@endif</span>
        <span class="place-summary">{{ $destination->summary }}</span>
    </a>
</article>
