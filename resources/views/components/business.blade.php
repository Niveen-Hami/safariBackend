@props(['business', 'as' => 'h3', 'eager' => false])

<article {{ $attributes->class('place') }} data-gov="{{ $business->governorate->slug }}">
    <a href="{{ route('businesses.show', $business) }}">
        <span class="place-photo">
            <x-photo :media="$business->cover()" :alt="$business->name" :gov="$business->governorate->slug" :eager="$eager" />
        </span>
        <{{ $as }} class="place-name">{{ $business->name }}</{{ $as }}>
        <span class="place-meta">{{ $business->type->name }}<i></i>{{ $business->governorate->name }}</span>
        <x-rating :value="$business->rating" :count="$business->reviews_count" />
        <span class="place-summary">{{ $business->summary }}</span>
    </a>
</article>
