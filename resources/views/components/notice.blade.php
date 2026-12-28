@props(['notice'])

@if ($notice)
    <span {{ $attributes->class(['notice', 'notice-'.$notice->state->value]) }}>{{ $notice->state->getLabel() }}</span>
@endif
