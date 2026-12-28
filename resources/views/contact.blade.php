<x-layout page="contact" :title="__('site.contact.title')" :description="__('site.contact.intro')">
    <div class="letter wrap">
        <header>
            <h1>{{ __('site.contact.title') }}</h1>
            <p>{{ __('site.contact.intro') }}</p>
            <address>
                <span>{{ site_text('contact.address') }}</span>
                <a href="tel:{{ preg_replace('/[^+\d]/', '', site_text('contact.phone')) }}" dir="ltr">{{ site_text('contact.phone') }}</a>
                <a href="mailto:{{ site_text('contact.email') }}" dir="ltr">{{ site_text('contact.email') }}</a>
            </address>
        </header>

        <div id="form" class="letter-paper">
            @if (session('sent'))
                <p class="letter-sent" role="status">{{ __('site.contact.sent') }}</p>
            @else
                <form method="post" action="{{ route('contact.store') }}" novalidate>
                    @csrf
                    @foreach (['name' => 'text', 'email' => 'email'] as $field => $type)
                        <label for="{{ $field }}">{{ __('site.contact.'.$field) }}</label>
                        <input id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $field }}" required @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                        @error($field) <p class="field-error" id="{{ $field }}-error">{{ $message }}</p> @enderror
                    @endforeach
                    <label for="message">{{ __('site.contact.message') }}</label>
                    <textarea id="message" name="message" rows="7" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message') <p class="field-error" id="message-error">{{ $message }}</p> @enderror
                    <div class="trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <button class="button" type="submit">{{ __('site.contact.send') }}</button>
                </form>
            @endif
        </div>
    </div>
</x-layout>
