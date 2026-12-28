<x-layout page="experiences" :title="__('site.experiences.title')" :description="__('site.experiences.intro')">
    <header class="opening wrap">
        <h1>{{ __('site.experiences.title') }}</h1>
        <p>{{ __('site.experiences.intro') }}</p>
    </header>

    <div class="journeys wrap">
        @forelse ($experiences as $experience)
            <article>
                <a href="{{ route('experiences.show', $experience) }}">
                    <x-photo :media="$experience->cover()" :alt="$experience->title" :eager="$loop->first" />
                    <div>
                        <h2>{{ $experience->title }}</h2>
                        <p>{{ $experience->summary }}</p>
                        <p class="journey-meta">
                            @if ($experience->duration_hours) <span>{{ __('site.place.hours_n', ['n' => $experience->duration_hours]) }}</span> @endif
                            @if ($experience->difficulty) <span>{{ $experience->difficulty->getLabel() }}</span> @endif
                            <span>{{ trans_choice('site.home.places', $experience->destinations_count) }}</span>
                        </p>
                        <x-season :months="$experience->season_months" />
                    </div>
                </a>
            </article>
        @empty
            <p>{{ __('site.experiences.empty') }}</p>
        @endforelse
    </div>
</x-layout>
