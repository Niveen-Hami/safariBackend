@if ($picks->isNotEmpty())
    <section class="picks wrap">
        <header>
            <h2>{{ site_text('home.picks_title') }}</h2>
            <a class="link" href="{{ route('destinations.index') }}">{{ site_text('home.picks_all') }}</a>
            <p>{{ site_text('home.region') }}</p>
        </header>
        @foreach ($picks as $place)
            <x-place :destination="$place" :class="'pick-'.($loop->iteration)" />
        @endforeach
    </section>
@endif
