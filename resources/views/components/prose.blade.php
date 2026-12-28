@props(['text'])

<div {{ $attributes->class('prose') }}>
    @foreach (preg_split('/\R{2,}/u', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
        <p>{!! nl2br(e($paragraph)) !!}</p>
    @endforeach
</div>
