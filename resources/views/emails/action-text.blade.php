{{ $title }}

{{ $greeting }}

@foreach ($intro as $line)
{{ $line }}
@endforeach

{{ $actionText }}:
{{ $actionUrl }}

@if (! empty($note))
{{ $note }}

@endif
@if (! empty($steps))
Langkah selanjutnya:
@foreach ($steps as $i => $step)
{{ $i + 1 }}. {{ $step[0] }} - {{ $step[1] }}
@endforeach

@endif
@foreach ($outro as $line)
{{ $line }}
@endforeach

Salam hangat,
Tim Pabalu

--
Pabalu · Smart Solution For UMKM · {{ url('/') }}
