@php
  $kind = $event->kind ?: 'hoat-dong';
  $label = $kindLabels[$kind] ?? $kind;
  $start = substr((string) $event->start_time, 0, 5);
  $end = $event->end_time ? substr((string) $event->end_time, 0, 5) : null;
@endphp
<article class="cal-row">
  <div class="cal-row__time">
    <strong>{{ $start ?: '—' }}</strong>
    @if($end)<span>{{ $end }}</span>@endif
  </div>
  <div class="cal-row__main">
    <div class="cal-row__top">
      <span class="cal-chip cal-chip--{{ $kind }}">{{ $label }}</span>
      <h3 class="cal-row__title">{{ $event->title }}</h3>
    </div>
    <ul class="cal-row__meta">
      @if($event->location)
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          {{ $event->location }}
        </li>
      @endif
      @if($event->audience)
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          {{ $event->audience }}
        </li>
      @endif
      @if($event->host)
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
          {{ $event->host }}
        </li>
      @endif
    </ul>
  </div>
</article>
