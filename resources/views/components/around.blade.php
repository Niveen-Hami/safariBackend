@props(['groups', 'destination'])

@if ($groups->isNotEmpty())
    <section class="around wrap">
        <header>
            <h2>{{ __('site.business.around', ['place' => $destination->name]) }}</h2>
            <a class="link" href="{{ route('businesses.index', ['governorate' => $destination->governorate->slug]) }}">{{ __('site.business.all_in', ['governorate' => $destination->governorate->name]) }}</a>
        </header>
        @foreach (App\Enums\BusinessGroup::cases() as $group)
            @continue(! $groups->has($group->value))
            <div class="around-group">
                <h3>{{ $group->getLabel() }}</h3>
                <ul>
                    @foreach ($groups[$group->value]->take(6) as $business)
                        <li><x-business-row :business="$business" /></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </section>
@endif
