<x-layout page="lost" :title="__('site.errors.404_title')" :index="false">
    <div class="lost wrap">
        <h1>{{ __('site.errors.404_title') }}</h1>
        <p>{{ __('site.errors.404_text') }}</p>
        <p><a class="button" href="{{ route('home') }}">{{ __('site.errors.home') }}</a></p>
    </div>
</x-layout>
