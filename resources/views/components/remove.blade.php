@props(['action'])

<form class="remove" method="post" action="{{ $action }}" data-confirm="{{ __('site.voices.confirm') }}">
    @csrf
    @method('delete')
    <button class="link" type="submit">{{ __('site.voices.delete') }}</button>
</form>
