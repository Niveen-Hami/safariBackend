@php($heading = $governorate?->name ?? __('site.map.title'))

<x-layout page="map" :title="$heading" :description="$governorate?->summary ?? __('site.map.intro')" :image="$governorate?->cover()?->src()">
    <div class="atlas" data-atlas data-show="map" @if ($governorate) data-gov="{{ $governorate->slug }}" @endif>
        <section class="atlas-side" aria-label="{{ __('site.map.list') }}">
            <div class="atlas-head">
                @if ($governorate)
                    <div class="kilim" aria-hidden="true"></div>
                @endif
                <h1>{{ $heading }}</h1>
                <p>{{ $governorate?->summary ?? __('site.map.intro') }}</p>
            </div>

            <form class="atlas-filters" data-filters>
                @if ($categories->isNotEmpty())
                    <fieldset>
                        <legend>{{ __('site.filters.type') }}</legend>
                        @foreach ($categories as $category)
                            <label class="tick"><input type="checkbox" name="type" value="{{ $category->slug }}"><span>{{ $category->name }}</span></label>
                        @endforeach
                    </fieldset>
                @endif
                <fieldset>
                    <legend>{{ __('site.filters.suits') }}</legend>
                    @foreach (App\Support\PlaceFilters::SUITS as $suit)
                        <label class="tick"><input type="checkbox" name="for" value="{{ $suit }}"><span>{{ __('site.filters.'.$suit) }}</span></label>
                    @endforeach
                </fieldset>
                @if ($businesses->isNotEmpty())
                    <fieldset>
                        <legend>{{ __('site.map.also') }}</legend>
                        @foreach (App\Enums\BusinessGroup::cases() as $group)
                            @continue(! $businesses->contains('group', $group->value))
                            <label class="tick"><input type="checkbox" name="extra" value="{{ $group->value }}"><span>{{ __('site.business.short.'.$group->value) }}</span></label>
                        @endforeach
                    </fieldset>
                @endif
                <div class="atlas-tools">
                    <button class="button button-quiet" type="button" data-near data-on="{{ __('site.map.near_on') }}" data-busy="{{ __('site.map.locating') }}">{{ __('site.map.near') }}</button>
                    <button class="link" type="reset" data-clear hidden>{{ __('site.filters.clear') }}</button>
                </div>
                <p class="atlas-status" role="status" data-status data-denied="{{ __('site.map.denied') }}" data-straight="{{ __('site.map.straight') }}"></p>
            </form>

            <ul class="atlas-list" data-list>
                @foreach ($destinations as $destination)
                    <li
                        data-id="{{ $destination->id }}"
                        data-gov="{{ $destination->governorate->slug }}"
                        data-type="{{ $destination->categories->pluck('slug')->join(' ') }}"
                        data-for="{{ collect(['family' => $destination->family_friendly, 'child' => $destination->child_friendly, 'car' => $destination->car_accessible, 'free' => $destination->isFree()])->filter()->keys()->join(' ') }}"
                    >
                        <a href="{{ route('destinations.show', $destination) }}">
                            <x-photo :media="$destination->cover()" alt="" :gov="$destination->governorate->slug" />
                            <span>
                                <strong>{{ $destination->name }}</strong>
                                <small>{{ $destination->categories->pluck('name')->take(2)->join(' · ') }}</small>
                                <small class="km" data-km data-template="{{ __('site.map.away', ['km' => '%s']) }}"></small>
                                <x-notice :notice="$destination->currentNotice" />
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="atlas-none" data-none @if ($destinations->isNotEmpty()) hidden @endif>{{ $destinations->isEmpty() ? __('site.governorates.empty') : __('site.filters.none') }}</p>
        </section>

        <div class="atlas-map">
            <div class="map" data-map
                data-tiles="{{ config('services.map.tiles') }}"
                data-lat="{{ $governorate?->latitude ?? 36.2 }}" data-lng="{{ $governorate?->longitude ?? 44.4 }}" data-zoom="{{ $governorate?->zoom ?? 8 }}"
                data-details="{{ __('site.map.details') }}" data-directions="{{ __('site.place.directions') }}" data-you="{{ __('site.map.you') }}"
                role="application" aria-label="{{ $heading }}"></div>
        </div>

        <button class="atlas-switch button" type="button" data-switch data-list-label="{{ __('site.map.show_list') }}" data-map-label="{{ __('site.map.show_map') }}">{{ __('site.map.show_list') }}</button>
        <script type="application/json" data-extras>{!! json_encode($businesses, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
        <script type="application/json" data-points>{!! json_encode($points, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </div>
</x-layout>
