<x-layout page="businesses" :title="__('site.business.title')" :description="__('site.business.intro')" :index="! array_filter($filters)">
    <header class="opening opening-split wrap">
        <div>
            <h1>{{ __('site.business.title') }}</h1>
            <p>{{ __('site.business.intro') }}</p>
        </div>
        <a class="button" href="{{ route('businesses.create') }}">{{ __('site.business.add') }}</a>
    </header>

    <form class="sieve" method="get" action="{{ route('businesses.index') }}">
        <div class="wrap">
            <div class="sieve-top">
                <label>
                    <span>{{ __('site.filters.search') }}</span>
                    <input type="search" name="q" value="{{ $filters['q'] }}" maxlength="80">
                </label>
                <label>
                    <span>{{ __('site.place.type') }}</span>
                    <select name="type">
                        <option value="">{{ __('site.business.all_types') }}</option>
                        @foreach (App\Enums\BusinessGroup::cases() as $group)
                            @continue(! $types->contains('group', $group))
                            <optgroup label="{{ $group->getLabel() }}">
                                @foreach ($types->where('group', $group) as $type)
                                    <option value="{{ $type->slug }}" @selected($filters['type'] === $type->slug)>{{ $type->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span>{{ __('site.filters.governorate') }}</span>
                    <select name="governorate">
                        <option value="">{{ __('site.filters.everywhere') }}</option>
                        @foreach ($governorates as $governorate)
                            <option value="{{ $governorate->slug }}" @selected($filters['governorate'] === $governorate->slug)>{{ $governorate->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button" type="submit">{{ __('site.business.show') }}</button>
            </div>
        </div>
    </form>

    <section class="market wrap">
        <p class="shelf-count">
            {{ trans_choice('site.business.found', $businesses->total()) }}
            @if (array_filter($filters))
                <a class="link" href="{{ route('businesses.index') }}">{{ __('site.filters.clear') }}</a>
            @endif
        </p>
        @foreach ($businesses as $business)
            <x-business :business="$business" as="h2" :eager="$loop->index < 3" />
        @endforeach
    </section>

    @if ($businesses->hasPages())
        <nav class="pages wrap">
            @if ($businesses->previousPageUrl())
                <a class="link" rel="prev" href="{{ $businesses->previousPageUrl() }}">{{ __('site.place.prev') }}</a>
            @endif
            <span>{{ $businesses->currentPage() }} / {{ $businesses->lastPage() }}</span>
            @if ($businesses->nextPageUrl())
                <a class="link" rel="next" href="{{ $businesses->nextPageUrl() }}">{{ __('site.place.next') }}</a>
            @endif
        </nav>
    @endif
</x-layout>
