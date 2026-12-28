@props(['value', 'count' => null])

@if ($value)
    <span {{ $attributes->class('rating') }}>
        <span class="rating-stars" style="--of-five: {{ round($value / 5 * 100) }}%" aria-hidden="true"></span>
        <span class="sr">{{ __('site.voices.out_of', ['n' => number_format($value, 1)]) }}</span>
        <span aria-hidden="true">{{ number_format($value, 1) }}</span>
        @if ($count) <small>{{ trans_choice('site.voices.count', $count) }}</small> @endif
    </span>
@endif
