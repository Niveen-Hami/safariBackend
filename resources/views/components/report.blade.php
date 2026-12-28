@props(['subject'])

<details class="report">
    <summary>{{ __('site.report.open') }}</summary>
    <form method="post" action="{{ route('report', ['kind' => App\Support\Voices::kind($subject), 'key' => $subject->getRouteKey()]) }}">
        @csrf
        <label>
            <span>{{ __('site.report.reason') }}</span>
            <select name="reason" required>
                @foreach (App\Enums\ReportReason::cases() as $reason)
                    <option value="{{ $reason->value }}">{{ $reason->getLabel() }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span>{{ __('site.report.note') }}</span>
            <input type="text" name="note" maxlength="1000">
        </label>
        <div class="trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <button class="button button-quiet" type="submit">{{ __('site.report.send') }}</button>
    </form>
</details>
