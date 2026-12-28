<x-layout page="about" :title="__('site.nav.about')" :description="site_text('about.intro')">
    <header class="opening wrap">
        <h1>{{ site_text('about.title') }}</h1>
        <p>{{ site_text('about.intro') }}</p>
    </header>
    <div class="about wrap">
        <x-prose :text="site_text('about.body')" class="prose-lead" />
        <div class="about-weave" aria-hidden="true">
            @foreach (['duhok', 'erbil', 'sulaymaniyah', 'halabja'] as $slug)
                <div class="kilim" data-gov="{{ $slug }}"></div>
            @endforeach
        </div>
    </div>
    <section class="soon wrap" id="app">
        <h2>{{ site_text('app.title') }}</h2>
        <p>{{ site_text('app.text') }}</p>
    </section>
</x-layout>
