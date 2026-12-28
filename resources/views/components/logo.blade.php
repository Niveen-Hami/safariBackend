@props(['name'])

@php
    $logo = App\Support\Theme::picture('logo');
    $onDark = App\Support\Theme::picture('logo_dark');
    $withName = ! $logo && ! $onDark || App\Models\Setting::read('logo_with_name', true);
@endphp

@if ($logo && $onDark)
    <img class="logo logo-for-light" src="{{ $logo }}" alt="{{ $withName ? '' : $name }}">
    <img class="logo logo-for-dark" src="{{ $onDark }}" alt="{{ $withName ? '' : $name }}">
@elseif ($logo || $onDark)
    <img class="logo" src="{{ $logo ?? $onDark }}" alt="{{ $withName ? '' : $name }}">
@else
    <x-mark />
@endif

@if ($withName)
    <span>{{ $name }}</span>
@endif
