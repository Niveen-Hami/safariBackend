@php
    $invalid = fn (string $field) => $errors->has($field) ? 'aria-invalid=true aria-describedby='.$field.'-error' : '';
@endphp

<x-layout page="offer" :title="__('site.offer.title')" :description="__('site.offer.intro')">
    <div class="letter wrap">
        <header>
            <h1>{{ __('site.offer.title') }}</h1>
            <p>{{ __('site.offer.intro') }}</p>
            <ol class="offer-steps">
                @foreach (__('site.offer.steps') as $step)
                    <li>{{ $step }}</li>
                @endforeach
            </ol>
        </header>

        <div id="form" class="letter-paper">
            @if (session('sent'))
                <p class="letter-sent" role="status">{{ __('site.offer.sent') }}</p>
            @else
                <form method="post" action="{{ route('businesses.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @if ($errors->any())
                        <p class="field-error" role="alert">{{ __('site.offer.errors.some') }}</p>
                    @endif

                    <h2>{{ __('site.offer.business') }}</h2>
                    <label for="business_name">{{ __('site.offer.business_name') }}</label>
                    <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" maxlength="120" required dir="auto" {{ $invalid('business_name') }}>
                    <x-field-error name="business_name" />

                    <label for="business_type_id">{{ __('site.place.type') }}</label>
                    <select id="business_type_id" name="business_type_id" required {{ $invalid('business_type_id') }}>
                        <option value="">{{ __('site.offer.choose') }}</option>
                        @foreach (App\Enums\BusinessGroup::cases() as $group)
                            @continue(! $types->contains('group', $group))
                            <optgroup label="{{ $group->getLabel() }}">
                                @foreach ($types->where('group', $group) as $type)
                                    <option value="{{ $type->id }}" @selected(old('business_type_id') == $type->id)>{{ $type->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-field-error name="business_type_id" />

                    <label for="governorate_id">{{ __('site.filters.governorate') }}</label>
                    <select id="governorate_id" name="governorate_id" required {{ $invalid('governorate_id') }}>
                        <option value="">{{ __('site.offer.choose') }}</option>
                        @foreach ($governorates as $governorate)
                            <option value="{{ $governorate->id }}" @selected(old('governorate_id') == $governorate->id)>{{ $governorate->name }}</option>
                        @endforeach
                    </select>
                    <x-field-error name="governorate_id" />

                    <label for="destination_id">{{ __('site.offer.near') }}</label>
                    <select id="destination_id" name="destination_id" {{ $invalid('destination_id') }}>
                        <option value="">{{ __('site.offer.near_none') }}</option>
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination->id }}" @selected(old('destination_id', request('near')) == $destination->id)>{{ $destination->name }}</option>
                        @endforeach
                    </select>
                    <x-field-error name="destination_id" />

                    <label for="description">{{ __('site.offer.description') }}</label>
                    <textarea id="description" name="description" rows="5" maxlength="3000" required dir="auto" {{ $invalid('description') }}>{{ old('description') }}</textarea>
                    <x-field-error name="description" />

                    <label for="address">{{ __('site.offer.address') }}</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" maxlength="190" dir="auto" {{ $invalid('address') }}>
                    <x-field-error name="address" />

                    <label for="map_url">{{ __('site.offer.map_url') }}</label>
                    <input id="map_url" type="url" name="map_url" value="{{ old('map_url') }}" maxlength="500" dir="ltr" {{ $invalid('map_url') }}>
                    <x-field-error name="map_url" />
                    <input type="hidden" name="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" value="{{ old('longitude') }}">
                    <button class="link here" type="button" data-here data-busy="{{ __('site.map.locating') }}" data-done="{{ __('site.offer.here_done') }}" data-denied="{{ __('site.map.denied') }}">{{ __('site.offer.here') }}</button>

                    <label for="website">{{ __('site.offer.website') }}</label>
                    <input id="website" type="url" name="website" value="{{ old('website') }}" maxlength="190" dir="ltr" {{ $invalid('website') }}>
                    <x-field-error name="website" />

                    <label for="photos">{{ __('site.offer.photos') }}</label>
                    <input id="photos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp">
                    @if ($errors->has('photos') || $errors->has('photos.*')) <p class="field-error">{{ __('site.offer.errors.photos') }}</p> @endif

                    <h2>{{ __('site.offer.you') }}</h2>
                    <label for="contact_name">{{ __('site.contact.name') }}</label>
                    <input id="contact_name" type="text" name="contact_name" value="{{ old('contact_name') }}" maxlength="100" autocomplete="name" required dir="auto" {{ $invalid('contact_name') }}>
                    <x-field-error name="contact_name" />

                    <label for="phone">{{ __('site.offer.phone') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" required dir="ltr" {{ $invalid('phone') }}>
                    <x-field-error name="phone" />

                    <label for="email">{{ __('site.offer.email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="190" autocomplete="email" dir="ltr" {{ $invalid('email') }}>
                    <x-field-error name="email" />

                    <label class="tick"><input type="checkbox" name="agree" value="1" required @checked(old('agree'))><span>{{ __('site.offer.agree') }}</span></label>
                    <x-field-error name="agree" />

                    <div class="trap" aria-hidden="true"><label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label></div>
                    <button class="button" type="submit">{{ __('site.offer.send') }}</button>
                </form>
            @endif
        </div>
    </div>
</x-layout>
