{{-- The business name as a wordmark: the first word bold, the rest regular. --}}
@php
    [$first, $rest] = array_pad(explode(' ', config('site.name'), 2), 2, '');
@endphp
<span {{ $attributes }}><strong>{{ $first }}</strong>{{ $rest !== '' ? ' '.$rest : '' }}</span>
