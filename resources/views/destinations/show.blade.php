@php
    $gov = $destination->governorate;
    $photos = $destination->media->where('kind', 'image')->values();
    $yesNo = fn (?bool $value) => $value === null ? null : __('site.place.'.($value ? 'yes' : 'no'));
    $minutes = $destination->visit_minutes;

    $facts = array_filter([
        'type' => $destination->categories->pluck('name')->join(' · '),
        'elevation' => $destination->elevation ? __('site.place.metres', ['n' => number_format($destination->elevation)]) : null,
        'fee' => match (true) {
            $destination->entry_fee === null => null,
            $destination->isFree() => __('site.place.free'),
            default => number_format($destination->entry_fee).' '.$destination->currency,
        },
        'hours' => $destination->opening_hours,
        'visit' => $minutes ? ($minutes >= 120 ? __('site.place.hours_n', ['n' => round($minutes / 60)]) : __('site.place.minutes', ['n' => $minutes])) : null,
        'road' => $destination->road_type?->getLabel(),
        'car' => $yesNo($destination->car_accessible),
        'family' => $yesNo($destination->family_friendly),
        'child' => $yesNo($destination->child_friendly),
    ]);

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'TouristAttraction',
        'name' => $destination->name,
        'description' => $destination->summary,
        'url' => route('destinations.show', $destination),
        'image' => $photos->map(fn ($photo) => url($photo->src()))->all(),
        'isAccessibleForFree' => $destination->entry_fee === null ? null : $destination->isFree(),
        'telephone' => $destination->phone,
        'geo' => $destination->hasCoordinates()
            ? ['@type' => 'GeoCoordinates', 'latitude' => $destination->latitude, 'longitude' => $destination->longitude]
            : null,
        'aggregateRating' => $destination->reviews_count
            ? ['@type' => 'AggregateRating', 'ratingValue' => round($destination->rating, 1), 'reviewCount' => $destination->reviews_count]
            : null,
        'address' => ['@type' => 'PostalAddress', 'addressRegion' => $gov->name, 'addressCountry' => 'IQ'],
    ], fn ($value) => $value !== null && $value !== []);
@endphp

<x-layout page="destination" :title="$destination->name" :description="$destination->summary" :image="$destination->cover()?->src()" :schema="$schema">
    <article data-gov="{{ $gov->slug }}">
        <header class="arrival">
            <div class="arrival-text">
                <p class="crumbs">
                    <a href="{{ route('governorates.show', $gov) }}">{{ $gov->name }}</a>
                </p>
                <h1>{{ $destination->name }}</h1>
                <p class="gov-also" aria-hidden="true">
                    @foreach (array_keys(config('locales.supported')) as $code)
                        @continue($code === app()->getLocale() || ! $destination->hasTranslation('name', $code))
                        <bdi lang="{{ $code }}">{{ $destination->getTranslation('name', $code) }}</bdi>
                    @endforeach
                </p>
                <p class="arrival-summary">{{ $destination->summary }}</p>

                @if ($notice = $destination->currentNotice)
                    <div class="arrival-notice notice-{{ $notice->state->value }}" role="status">
                        <strong>{{ $notice->state->getLabel() }}</strong>
                        @if ($notice->body) <span>{{ $notice->body }}</span> @endif
                    </div>
                @endif

                <x-rating :value="$destination->rating" :count="$destination->reviews_count" />

                <p class="arrival-actions">
                    @if ($destination->hasCoordinates() || $destination->map_url)
                        <a class="button" href="{{ route('destinations.directions', $destination) }}" rel="nofollow noopener" target="_blank">{{ __('site.place.directions') }}</a>
                    @endif
                    @if ($destination->hasCoordinates())
                        <button class="link" type="button" data-distance data-lat="{{ $destination->latitude }}" data-lng="{{ $destination->longitude }}" data-template="{{ __('site.map.away', ['km' => '%s']) }}" data-busy="{{ __('site.map.locating') }}" data-denied="{{ __('site.map.denied') }}">{{ __('site.map.distance') }}</button>
                    @endif
                </p>
            </div>
            <div class="arrival-photo">
                <x-photo :media="$destination->cover()" :alt="$destination->name" :gov="$gov->slug" full eager />
            </div>
        </header>
        <div class="kilim" aria-hidden="true"></div>

        <div class="wrap visit">
            <div class="visit-main">
                <h2>{{ __('site.place.about') }}</h2>
                <x-prose :text="$destination->description" />

                @if ($destination->visitor_notes)
                    <aside class="margin-note">
                        <h3>{{ __('site.place.before') }}</h3>
                        <x-prose :text="$destination->visitor_notes" />
                    </aside>
                @endif
            </div>

            <div class="visit-facts">
                <dl>
                    @foreach ($facts as $key => $value)
                        <div><dt>{{ __('site.place.'.$key) }}</dt><dd>{{ $value }}</dd></div>
                    @endforeach
                    @if ($destination->season_months || $destination->best_time)
                        <div class="wide">
                            <dt>{{ __('site.place.best') }}</dt>
                            <dd>
                                {{ $destination->best_time }}
                                @if ($destination->season_months) <x-season :months="$destination->season_months" /> @endif
                            </dd>
                        </div>
                    @endif
                    @if ($destination->amenities->isNotEmpty())
                        <div class="wide"><dt>{{ __('site.place.amenities') }}</dt><dd>{{ $destination->amenities->pluck('name')->join(' · ') }}</dd></div>
                    @endif
                    @if ($destination->phone || $destination->website || $destination->instagram || $destination->facebook)
                        <div class="wide">
                            <dt>{{ __('site.place.contact') }}</dt>
                            <dd class="contacts">
                                @if ($destination->phone) <a href="tel:{{ preg_replace('/[^+\d]/', '', $destination->phone) }}" dir="ltr">{{ $destination->phone }}</a> @endif
                                @foreach (['website' => __('site.place.website'), 'instagram' => 'Instagram', 'facebook' => 'Facebook'] as $field => $label)
                                    @if ($destination->$field) <a href="{{ $destination->$field }}" rel="noopener nofollow" target="_blank">{{ $label }}</a> @endif
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

        <x-album :media="$destination->media" :name="$destination->name" />

        <x-whereabouts :place="$destination" :points="App\Support\MapPoints::from([$destination])" :url="route('destinations.show', $destination)" :on-map="route('governorates.show', $gov).'#place-'.$destination->id" :qr="$qr" />

        <x-around :groups="$around" :destination="$destination" />

        <x-voices :subject="$destination" :reviews="$voices['reviews']" :files="$voices['files']" :my-review="$voices['myReview']" :my-files="$voices['myFiles']" />

        @if (count($nearby))
            <section class="nearby wrap">
                <h2>{{ __('site.place.nearby') }}</h2>
                <div>
                    @foreach ($nearby as $other)
                        <x-place :destination="$other" />
                    @endforeach
                </div>
            </section>
        @endif

        @if ($destination->experiences->isNotEmpty())
            <p class="part-of wrap">
                {{ __('site.place.part_of') }}
                @foreach ($destination->experiences as $experience)
                    <a class="link" href="{{ route('experiences.show', $experience) }}">{{ $experience->title }}</a>
                @endforeach
            </p>
        @endif
    </article>
</x-layout>
