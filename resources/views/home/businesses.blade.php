@if ($businesses->isNotEmpty())
    <section class="most-visited">
        <div class="wrap">
            <header>
                <h2>{{ site_text('home.businesses_title') }}</h2>
                <a class="link" href="{{ route('businesses.index') }}">{{ site_text('home.businesses_all') }}</a>
            </header>
            <ol>
                @foreach ($businesses as $business)
                    <li><x-business-row :business="$business" /></li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
