<x-layout page="experience" :title="$experience->title" :description="$experience->summary" :image="$experience->cover()?->src()">
    <article>
        <header class="arrival arrival-journey">
            <div class="arrival-text">
                <p class="crumbs"><a href="{{ route('experiences.index') }}">{{ __('site.nav.experiences') }}</a></p>
                <h1>{{ $experience->title }}</h1>
                <p class="arrival-summary">{{ $experience->summary }}</p>
                <dl class="arrival-facts">
                    @if ($experience->duration_hours) <div><dt>{{ __('site.experiences.duration') }}</dt><dd>{{ __('site.place.hours_n', ['n' => $experience->duration_hours]) }}</dd></div> @endif
                    @if ($experience->difficulty) <div><dt>{{ __('site.experiences.difficulty') }}</dt><dd>{{ $experience->difficulty->getLabel() }}</dd></div> @endif
                    @if ($experience->season_months) <div><dt>{{ __('site.experiences.season') }}</dt><dd><x-season :months="$experience->season_months" /></dd></div> @endif
                </dl>
            </div>
            <div class="arrival-photo"><x-photo :media="$experience->cover()" :alt="$experience->title" full eager /></div>
        </header>
        <div class="kilim" aria-hidden="true"></div>

        <div class="wrap visit">
            <div class="visit-main">
                <x-prose :text="$experience->description" class="prose-lead" />
            </div>
            @if ($experience->packing)
                <aside class="packing">
                    <h2>{{ __('site.experiences.packing') }}</h2>
                    <ul>
                        @foreach (preg_split('/\R/u', trim($experience->packing)) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </aside>
            @endif
        </div>

        @if ($experience->destinations->isNotEmpty())
            <section class="stops">
                <div class="stops-list">
                    <h2>{{ __('site.experiences.stops') }}</h2>
                    <ol>
                        @foreach ($experience->destinations as $destination)
                            <li data-gov="{{ $destination->governorate->slug }}">
                                <a href="{{ route('destinations.show', $destination) }}">
                                    <strong>{{ $destination->name }}</strong>
                                    <span>{{ $destination->summary }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
                @if ($points->isNotEmpty())
                    <x-mini-map :points="$points" route :label="__('site.experiences.stops')" />
                @endif
            </section>
        @endif
    </article>
</x-layout>
