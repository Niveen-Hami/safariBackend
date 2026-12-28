@props(['governorates', 'places'])

@use('App\Support\RegionMap')

<svg {{ $attributes->class('region') }} viewBox="0 0 {{ RegionMap::WIDTH }} {{ RegionMap::HEIGHT }}" role="group" aria-label="{{ __('site.nav.governorates') }}">
    @foreach ($governorates as $governorate)
        @continue(! $outline = RegionMap::outline($governorate->slug))
        @php([$x, $y] = RegionMap::label($governorate->slug))
        <a href="{{ route('governorates.show', $governorate) }}" class="region-part" data-gov="{{ $governorate->slug }}" data-pair="{{ $governorate->slug }}" aria-label="{{ $governorate->name }}">
            <path class="region-shape" d="{{ $outline }}" />
            <text x="{{ $x }}" y="{{ $y }}" text-anchor="middle">{{ $governorate->name }}</text>
        </a>
    @endforeach
    @foreach ($places as $place)
        @continue(! $place->hasCoordinates())
        @php([$x, $y] = RegionMap::project($place->latitude, $place->longitude))
        <path class="region-dot" d="M{{ $x }} {{ $y - 6 }}l5 6-5 6-5-6z"><title>{{ $place->name }}</title></path>
    @endforeach
</svg>
