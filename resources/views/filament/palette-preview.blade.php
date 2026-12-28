@use('App\Support\Theme')

<div class="palette" style="background: {{ $colors['page'] }}; color: {{ $colors['ink'] }}">
    <div class="palette-bar" style="background: {{ $colors['dark'] }}; color: {{ Theme::textOn($colors['dark']) }}">
        <strong>{{ site_text('site.name') }}</strong>
        <span style="color: {{ $colors['accent'] }}">{{ __('site.nav.map') }}</span>
        <span>{{ __('site.nav.destinations') }}</span>
    </div>
    <div class="palette-body">
        <div>
            <strong class="palette-title">{{ site_text('home.picks_title') }}</strong>
            <p>{{ Str::limit(site_text('home.region'), 110) }}</p>
            <span class="palette-button" style="background: {{ $colors['button'] }}; color: {{ Theme::textOn($colors['button']) }}">{{ site_text('home.button') }}</span>
        </div>
        <div class="palette-box" style="background: {{ $colors['panel'] }}">{{ __('site.place.before') }}</div>
        <div class="palette-box" style="background: {{ $colors['section'] }}; color: {{ Theme::textOn($colors['section']) }}">
            {{ __('site.months')[3] }} <span style="color: {{ $colors['accent'] }}">{{ __('site.months')[4] }}</span>
        </div>
    </div>
    <div class="palette-govs">
        @foreach (array_keys(config('theme.governorates')) as $slug)
            <span style="background: {{ $colors[$slug] }}; color: {{ Theme::textOn($colors[$slug]) }}">{{ __('admin.colors.'.$slug) }}</span>
        @endforeach
    </div>
</div>

@if ($pairs = Theme::hardToRead($colors))
    <ul class="palette-warning" role="status">
        @foreach ($pairs as [$text, $background])
            <li>{{ __('admin.messages.hard_to_read', ['text' => __('admin.colors.'.$text), 'background' => __('admin.colors.'.$background)]) }}</li>
        @endforeach
    </ul>
@endif
