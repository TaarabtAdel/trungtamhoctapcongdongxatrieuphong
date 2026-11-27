@php
  $d = \Illuminate\Support\Carbon::parse($date);
  $tone = $tone ?? 'clay';
@endphp
<div class="date-stamp">
  <div class="date-stamp__m {{ $tone === 'forest' ? 'is-forest' : '' }}">Th{{ $d->format('n') }}</div>
  <div class="date-stamp__d">{{ $d->format('d') }}</div>
</div>
