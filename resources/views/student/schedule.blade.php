@extends('portal.layouts.app', ['portal' => 'student'])
@section('title', 'Lịch học')
@section('crumb', 'Lịch học')
@section('content')
<div class="portal-welcome">
  <h1>Lịch học</h1>
  <p>Các buổi học của lớp bạn đang tham gia. <a href="{{ route('events.index') }}">Xem lịch trung tâm →</a></p>
</div>

@forelse($grouped as $date => $sessions)
  @php
    $d = \Carbon\Carbon::parse($date);
    $label = $d->isToday() ? 'Hôm nay' : ($d->isTomorrow() ? 'Ngày mai' : $d->translatedFormat('l'));
  @endphp
  <div class="portal-panel">
    <div class="portal-panel__head">{{ $label }} · {{ $d->format('d/m/Y') }}</div>
    <div class="portal-panel__body">
      @foreach($sessions as $sess)
        @php $c = $sess->classRoom; @endphp
        <div class="portal-row">
          <div class="portal-row__main">
            <strong>{{ $sess->topic ?: $c?->name }}</strong>
            <div class="portal-row__meta">
              {{ $c?->start_time }}–{{ $c?->end_time }}
              · <span class="portal-badge">{{ $c?->mode }}</span>
              · {{ $c?->course?->title }}
            </div>
            <div class="portal-row__meta">{{ $c?->location ?: '—' }}</div>
          </div>
          @if($c?->online_link)
            <a href="{{ $c->online_link }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Vào lớp</a>
          @endif
        </div>
      @endforeach
    </div>
  </div>
@empty
  <div class="portal-panel"><div class="portal-panel__body--pad text-muted">Chưa có lịch học.</div></div>
@endforelse
@endsection
