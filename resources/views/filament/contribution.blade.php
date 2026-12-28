@if ($contribution->kind === 'video')
    <video controls preload="metadata" src="{{ $contribution->src() }}" style="width: 100%; max-height: 70vh"></video>
@else
    <img src="{{ $contribution->src() }}" alt="" style="width: 100%; max-height: 70vh; object-fit: contain">
@endif
<p dir="auto">{{ $contribution->caption }}</p>
