@props(['business'])

<a {{ $attributes->class('business-row') }} href="{{ route('businesses.show', $business) }}">
    <x-photo :media="$business->cover()" alt="" :gov="$business->governorate->slug" />
    <span>
        <strong>{{ $business->name }}</strong>
        <small>{{ collect([
            $business->type->name,
            $business->km === null ? $business->governorate->name : __('site.map.away', ['km' => $business->km < 10 ? number_format($business->km, 1) : round($business->km)]),
            $business->price_level?->getLabel(),
        ])->filter()->join(' · ') }}</small>
        <x-rating :value="$business->rating" :count="$business->reviews_count" />
    </span>
</a>
