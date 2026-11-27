@extends('portal.layouts.app', ['portal' => 'student'])
@section('title', 'Khóa học của tôi')
@section('crumb', 'Khóa học của tôi')
@section('content')
<div class="portal-welcome">
  <h1>Khóa học của tôi</h1>
  <p>Theo dõi tiến độ và tiếp tục bài học còn dang dở.</p>
</div>

@forelse($cards as $card)
  @php
    $course = $card['course'];
    $cta = match($card['status']) {
      'done' => ['Ôn tập', 'btn-outline-primary'],
      'continue' => ['Học tiếp', 'btn-primary'],
      default => ['Bắt đầu', 'btn-primary'],
    };
    $target = $card['next'] ?: (($course->lessons[0]['id'] ?? null));
  @endphp
  <div class="portal-panel">
    <div class="portal-panel__body--pad">
      <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap:.75rem">
        <div style="flex:1 1 220px">
          <h5 class="mb-1">{{ $course->title }}</h5>
          <div class="text-muted small mb-2">{{ \App\Support\AdminLabels::mode($course->mode) }} · {{ $course->hours }} giờ · {{ count($course->lessons ?? []) }} bài</div>
          <div class="d-flex justify-content-between small mb-1">
            <span>{{ count($card['progress']->completed_lessons ?? []) }}/{{ count($course->lessons ?? []) }} bài</span>
            <span>{{ $card['pct'] }}%</span>
          </div>
          <div class="progress-thin"><span style="width:{{ $card['pct'] }}%"></span></div>
        </div>
        @if($target)
          <a class="btn btn-sm {{ $cta[1] }}" href="{{ route('student.learn', [$course, $target]) }}">{{ $cta[0] }}</a>
        @endif
      </div>
    </div>
  </div>
@empty
  <div class="portal-panel"><div class="portal-panel__body--pad text-muted">Chưa có khóa học. Khi được xếp lớp, khóa sẽ xuất hiện tại đây.</div></div>
@endforelse
@endsection
