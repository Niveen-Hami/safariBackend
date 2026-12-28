@php
    $gov = $business->governorate;
    $links = array_filter([
        __('site.place.website') => $business->website,
        'Instagram' => $business->instagram,
        'Facebook' => $business->facebook,
    ]);

    $facts = array_filter([
        __('site.place.type') => $business->type->name,
        __('site.business.price') => $business->price_level?->getLabel(),
        __('site.place.hours') => $business->opening_hours,
        __('site.place.family') => $business->family_friendly === null ? null : __('site.place.'.($business->family_friendly ? 'yes' : 'no')),
    ]);

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => $business->type->group->schemaType(),
        'name' => $business->name,
        'description' => $business->summary,
        'url' => route('businesses.show', $business),
        'image' => $business->media->where('kind', 'image')->map(fn ($photo) => url($photo->src()))->values()->all(),
        'telephone' => $business->phone,
        'geo' => $business->hasCoordinates()
            ? ['@type' => 'GeoCoordinates', 'latitude' => $business->latitude, 'longitude' => $business->longitude]
            : null,
        'aggregateRating' => $business->reviews_count
            ? ['@type' => 'AggregateRating', 'ratingValue' => round($business->rating, 1), 'reviewCount' => $business->reviews_count]
            : null,
        'address' => array_filter(['@type' => 'PostalAddress', 'streetAddress' => $business->address, 'addressRegion' => $gov->name, 'addressCountry' => 'IQ']),
    ], fn ($value) => $value !== null && $value !== []);
@endphp

<x-layout page="business" :title="$business->name" :description="$business->summary" :image="$business->cover()?->src()" :schema="$schema">
    <article data-gov="{{ $gov->slug }}">
        <header class="arrival arrival-business">
            <div class="arrival-text">
                <p class="crumbs">
                    <a href="{{ route('businesses.index', ['type' => $business->type->slug]) }}">{{ $business->type->name }}</a>
                    <a href="{{ route('governorates.show', $gov) }}">{{ $gov->name }}</a>
                </p>
                <h1>{{ $business->name }}</h1>
                <x-rating :value="$business->rating" :count="$business->reviews_count" />
                <p class="arrival-summary">{{ $business->summary }}</p>
                @if ($business->is_recommended)
                    <p class="recommended">{{ __('site.business.recommended') }}</p>
                @endif
                <p class="arrival-actions">
                    @if ($business->phone)
                        <a class="button" href="tel:{{ preg_replace('/[^+\d]/', '', $business->phone) }}">{{ __('site.business.call') }}</a>
                    @endif
                    @if ($business->whatsapp)
                        <a class="link" href="https://wa.me/{{ App\Support\Phone::international($business->whatsapp) }}" rel="noopener nofollow" target="_blank">{{ __('site.business.whatsapp') }}</a>
                    @endif
                    @if ($business->hasCoordinates() || $business->map_url)
                        <a class="link" href="{{ route('businesses.directions', $business) }}" rel="nofollow noopener" target="_blank">{{ __('site.place.directions') }}</a>
                    @endif
                </p>
            </div>
            <div class="arrival-photo">
                <x-photo :media="$business->cover()" :alt="$business->name" :gov="$gov->slug" full eager />
            </div>
        </header>
        <div class="kilim" aria-hidden="true"></div>

        <div class="wrap visit">
            <div class="visit-main">
                @if ($business->description)
                    <h2>{{ __('site.business.about') }}</h2>
                    <x-prose :text="$business->description" />
                @endif
            </div>
            <div class="visit-facts">
                <dl>
                    @foreach ($facts as $label => $value)
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                    @if ($business->phone || $links)
                        <div class="wide">
                            <dt>{{ __('site.place.contact') }}</dt>
                            <dd class="contacts">
                                @if ($business->phone) <a href="tel:{{ preg_replace('/[^+\d]/', '', $business->phone) }}" dir="ltr">{{ $business->phone }}</a> @endif
                                @foreach ($links as $label => $link)
                                    <a href="{{ $link }}" rel="noopener nofollow" target="_blank">{{ $label }}</a>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
                @if ($business->verified_at)
                    <p class="quiet checked">{{ __('site.business.checked', ['date' => __('site.months')[$business->verified_at->month - 1].' '.$business->verified_at->year]) }}</p>
                @endif
            </div>
        </div>

        <x-album :media="$business->media" :name="$business->name" />

        <x-whereabouts :place="$business" :points="App\Support\MapPoints::businesses([$business])" :url="route('businesses.show', $business)" :qr="$qr" />

        <x-voices :subject="$business" :reviews="$voices['reviews']" :files="$voices['files']" :my-review="$voices['myReview']" :my-files="$voices['myFiles']" />

        @if ($nearby->isNotEmpty())
            <section class="nearby wrap">
                <h2>{{ __('site.business.while_here') }}</h2>
                <div>
                    @foreach ($nearby as $destination)
                        <x-place :destination="$destination" />
                    @endforeach
                </div>
            </section>
        @endif
    </article>
</x-layout>
