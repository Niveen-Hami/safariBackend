@props(['item'])

<p class="moderation moderation-{{ $item->status->value }}">
    @switch($item->status)
        @case(App\Enums\Moderation::Pending) {{ __('site.voices.waiting') }} @break
        @case(App\Enums\Moderation::Approved) {{ __('site.voices.published') }} @break
        @case(App\Enums\Moderation::Rejected) {{ __('site.voices.refused') }} <bdi>{{ $item->reject_reason }}</bdi> @break
    @endswitch
</p>
