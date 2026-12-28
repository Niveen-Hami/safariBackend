@props(['points', 'route' => false, 'label' => ''])

<div {{ $attributes->class('mini-map') }} data-mini-map data-tiles="{{ config('services.map.tiles') }}"
    data-details="{{ __('site.map.details') }}" data-directions="{{ __('site.place.directions') }}"
    @if ($route) data-route @endif role="application" aria-label="{{ $label }}">
    <script type="application/json">{!! json_encode($points, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</div>
