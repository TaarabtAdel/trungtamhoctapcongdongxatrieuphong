@extends('portal.layouts.app', ['portal' => 'student'])
@section('title', 'Tổng quan')
@section('crumb', 'Tổng quan')
@section('content')
<div class="portal-welcome">
  <h1>Chào {{ $firstName }}, hôm nay học gì nhé?</h1>
  <p>
    @if($student)
      {{ $student->village ? $student->village.' · ' : '' }}
      Tham gia từ {{ optional($student->joined_at)->format('d/m/Y') ?: '—' }}
    @endif
  </p>
</div>

@if($continue)
  <a class="portal-hero" href="{{ route('student.learn', [$continue['course'], $continue['next']]) }}">
    <div class="portal-hero__kicker">Học tiếp</div>
    <h2 class="portal-hero__title">{{ $continue['course']->title }}</h2>
    <div class="portal-hero__bar"><span style="width:{{ $continue['pct'] }}%"></span></div>
    <div class="portal-hero__cta">{{ $continue['pct'] }}% · Bấm để vào bài học tiếp theo →</div>
  </a>
@endif

<div class="portal-stat-grid">
  <div class="portal-stat"><strong>{{ $stats['enrolled'] }}</strong><span>Khóa học đã ghi danh</span></div>
  <div class="portal-stat"><strong>{{ $stats['completed'] }}</strong><span>Khóa đã hoàn thành</span></div>
  <div class="portal-stat"><strong>{{ $stats['avgScore'] !== null ? $stats['avgScore'] : '—' }}</strong><span>Điểm kiểm tra TB</span></div>
  <div class="portal-stat"><strong>{{ $stats['attendance'] !== null ? $stats['attendance'].'%' : '—' }}</strong><span>Chuyên cần lớp trực tiếp</span></div>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="portal-panel">
      <div class="portal-panel__head">Lịch học sắp tới</div>
      <div class="portal-panel__body">
        @forelse($upcoming as $sess)
          @php $c = $sess->classRoom; @endphp
          <div class="portal-row">
            <div class="portal-row__main">
              <strong>{{ optional($sess->session_date)->translatedFormat('l d/m') }}</strong>
              <div class="portal-row__meta">
                {{ $c?->start_time }}–{{ $c?->end_time }}
                · <span class="portal-badge">{{ $c?->mode }}</span>
              </div>
              <div>{{ $sess->topic ?: $c?->course?->title }}</div>
              <div class="portal-row__meta">{{ $c?->location }}</div>
            </div>
          </div>
        @empty
          <p class="text-muted p-3 mb-0">Chưa có buổi học sắp tới.</p>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="portal-panel">
      <div class="portal-panel__head">Lớp học của tôi</div>
      <div class="portal-panel__body">
        @forelse($classes as $class)
          <div class="portal-row">
            <div class="portal-row__main">
              <strong>{{ $class->name }}</strong>
              <div class="portal-row__meta">
                <span class="portal-badge">{{ \App\Support\AdminLabels::mode($class->mode) }}</span>
                · {{ $class->location ?: '—' }}
                · {{ $class->start_time }}–{{ $class->end_time }}
              </div>
            </div>
            @if($class->online_link)
              <a href="{{ $class->online_link }}" class="btn btn-sm btn-primary" target="_blank" rel="noopener">Vào lớp</a>
            @elseif($class->course)
              <a href="{{ route('student.learn', $class->course) }}" class="btn btn-sm btn-outline-primary">Học online</a>
            @endif
          </div>
        @empty
          <p class="text-muted p-3 mb-0">Bạn chưa được xếp vào lớp nào.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
