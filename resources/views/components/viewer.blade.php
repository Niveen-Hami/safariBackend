@once
    <template id="viewer">
        <dialog class="viewer" aria-label="{{ __('site.place.gallery') }}">
            <img alt="">
            <div class="viewer-bar">
                <p></p>
                <button class="link" type="button" data-step="-1">{{ __('site.place.prev') }}</button>
                <button class="link" type="button" data-step="1">{{ __('site.place.next') }}</button>
                <button class="link" type="button" data-close>{{ __('site.nav.close') }}</button>
            </div>
        </dialog>
    </template>
@endonce
