@props(['months' => []])

@php($names = __('site.months'))

<ol {{ $attributes->class('season') }} aria-label="{{ __('site.place.months') }}">
    @foreach ($names as $i => $name)
        <li @class(['on' => in_array($i + 1, $months ?? [])])>
            <span aria-hidden="true">{{ $i + 1 }}</span>
            <span class="sr">{{ $name }}: {{ in_array($i + 1, $months ?? []) ? __('site.place.yes') : __('site.place.no') }}</span>
        </li>
    @endforeach
</ol>
