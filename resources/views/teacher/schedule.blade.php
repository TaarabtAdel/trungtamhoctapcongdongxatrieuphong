@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Lịch học')
@section('crumb', 'Lịch học')
@section('content')
<div class="portal-welcome"><h1>Lịch dạy</h1><p>Buổi học các lớp bạn phụ trách.</p></div>
@forelse($grouped as $date => $sessions)
  @php $d = \Carbon\Carbon::parse($date); @endphp
  <div class="portal-panel">
    <div class="portal-panel__head">{{ $d->isToday() ? 'Hôm nay' : $d->translatedFormat('l') }} · {{ $d->format('d/m/Y') }}</div>
    <div class="portal-panel__body">
      @foreach($sessions as $sess)
        @php $c = $sess->classRoom; @endphp
        <div class="portal-row">
          <div class="portal-row__main">
            <strong>{{ $c?->code }} — {{ $sess->topic ?: $c?->name }}</strong>
            <div class="portal-row__meta">{{ $c?->start_time }}–{{ $c?->end_time }} · {{ $c?->location }}</div>
          </div>
          <a href="{{ route('teacher.attendance.edit', $sess) }}" class="btn btn-sm btn-primary">Điểm danh</a>
        </div>
      @endforeach
    </div>
  </div>
@empty
  <div class="portal-panel"><div class="portal-panel__body--pad text-muted">Chưa có lịch.</div></div>
@endforelse
@endsection
