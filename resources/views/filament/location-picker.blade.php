<div
    x-data="locationPicker({
        latitude: $wire.$entangle('data.latitude'),
        longitude: $wire.$entangle('data.longitude'),
        tiles: @js(config('services.map.tiles')),
    })"
>
    <div wire:ignore x-ref="map" class="picker-map"></div>
    <div class="picker-row">
        <x-filament::button color="gray" x-on:click="useMyLocation" x-bind:disabled="busy">
            {{ __('admin.actions.use_gps') }}
        </x-filament::button>
        <span>{{ __('admin.help.pin') }}</span>
    </div>
    <p x-cloak x-show="failed" class="picker-error">{{ __('admin.messages.gps_failed') }}</p>
</div>
