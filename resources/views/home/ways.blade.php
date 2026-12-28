@if ($experiences->isNotEmpty())
    <section class="ways">
        <div class="wrap">
            <h2>{{ site_text('home.ways_title') }}</h2>
            <ol>
                @foreach ($experiences as $experience)
                    <li>
                        <a href="{{ route('experiences.show', $experience) }}">
                            <span class="way-title">{{ $experience->title }}</span>
                            <span class="way-text">{{ $experience->summary }}</span>
                            <span class="way-time">{{ __('site.place.hours_n', ['n' => $experience->duration_hours]) }}</span>
                            <x-photo :media="$experience->cover()" alt="" />
                        </a>
                    </li>
                @endforeach
            </ol>
            <a class="link" href="{{ route('experiences.index') }}">{{ site_text('home.ways_all') }}</a>
        </div>
    </section>
@endif
