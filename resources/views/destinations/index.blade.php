<x-layout page="destinations" :title="__('site.destinations.title')" :description="__('site.destinations.intro')" :index="! $filters->any()">
    <header class="opening wrap">
        <h1>{{ __('site.destinations.title') }}</h1>
        <p>{{ __('site.destinations.intro') }}</p>
    </header>

    <form class="sieve" method="get" action="{{ route('destinations.index') }}" data-autosubmit>
        <div class="wrap">
            <div class="sieve-top">
                <label>
                    <span>{{ __('site.filters.search') }}</span>
                    <input type="search" name="q" value="{{ $filters->search }}" maxlength="80">
                </label>
                <label>
                    <span>{{ __('site.filters.governorate') }}</span>
                    <select name="governorate">
                        <option value="">{{ __('site.filters.everywhere') }}</option>
                        @foreach ($governorates as $governorate)
                            <option value="{{ $governorate->slug }}" @selected($filters->governorate === $governorate->slug)>{{ $governorate->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button" type="submit">{{ __('site.filters.apply') }}</button>
            </div>
            <fieldset>
                <legend>{{ __('site.filters.type') }}</legend>
                @foreach ($categories as $category)
                    <label class="tick"><input type="checkbox" name="type[]" value="{{ $category->slug }}" @checked(in_array($category->slug, $filters->types))><span>{{ $category->name }}</span></label>
                @endforeach
            </fieldset>
            <fieldset>
                <legend>{{ __('site.filters.suits') }}</legend>
                @foreach (App\Support\PlaceFilters::SUITS as $suit)
                    <label class="tick"><input type="checkbox" name="for[]" value="{{ $suit }}" @checked(in_array($suit, $filters->suits))><span>{{ __('site.filters.'.$suit) }}</span></label>
                @endforeach
            </fieldset>
        </div>
    </form>

    <section class="shelf wrap">
        <p class="shelf-count">
            {{ trans_choice('site.filters.found', $destinations->total()) }}
            @if ($filters->any())
                <a class="link" href="{{ route('destinations.index') }}">{{ __('site.filters.clear') }}</a>
            @endif
        </p>
        @forelse ($destinations as $destination)
            <x-place :destination="$destination" as="h2" :eager="$loop->index < 2" />
        @empty
            <p class="shelf-none">{{ __('site.filters.none') }}</p>
        @endforelse
    </section>

    @if ($destinations->hasPages())
        <nav class="pages wrap">
            @if ($destinations->previousPageUrl())
                <a class="link" rel="prev" href="{{ $destinations->previousPageUrl() }}">{{ __('site.place.prev') }}</a>
            @endif
            <span>{{ $destinations->currentPage() }} / {{ $destinations->lastPage() }}</span>
            @if ($destinations->nextPageUrl())
                <a class="link" rel="next" href="{{ $destinations->nextPageUrl() }}">{{ __('site.place.next') }}</a>
            @endif
        </nav>
    @endif
</x-layout>
