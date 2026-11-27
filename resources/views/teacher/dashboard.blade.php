@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Tổng quan')
@section('crumb', 'Tổng quan')
@section('content')
<div class="portal-welcome">
  <h1>Xin chào{{ $teacher ? ', '.$teacher->name : '' }}</h1>
  <p>Lớp được phân công, điểm danh và bài giảng của bạn.</p>
</div>

@if($pendingAttendance->isNotEmpty())
  <div class="alert alert-warning">
    Có <strong>{{ $pendingAttendance->count() }}</strong> buổi chưa điểm danh.
    <a href="{{ route('teacher.attendance.index') }}" class="alert-link">Vào điểm danh →</a>
  </div>
@endif

<div class="portal-stat-grid">
  <div class="portal-stat"><strong>{{ $stats['classes'] }}</strong><span>Lớp phụ trách</span></div>
  <div class="portal-stat"><strong>{{ $stats['students'] }}</strong><span>Học viên</span></div>
  <div class="portal-stat"><strong>{{ $stats['courses'] }}/{{ $stats['lessons'] }}</strong><span>Khóa / bài giảng</span></div>
  <div class="portal-stat"><strong>{{ $stats['attendance'] !== null ? $stats['attendance'].'%' : '—' }}</strong><span>Chuyên cần TB</span></div>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="portal-panel">
      <div class="portal-panel__head">Lịch dạy sắp tới</div>
      <div class="portal-panel__body">
        @forelse($upcoming as $sess)
          @php $c = $sess->classRoom; @endphp
          <div class="portal-row">
            <div class="portal-row__main">
              <strong>{{ optional($sess->session_date)->format('d/m/Y') }}</strong>
              <div class="portal-row__meta">{{ $c?->start_time }}–{{ $c?->end_time }} · {{ $c?->code }}</div>
              <div>{{ $sess->topic ?: $c?->name }}</div>
            </div>
            <a href="{{ route('teacher.attendance.edit', $sess) }}" class="btn btn-sm btn-outline-primary">Điểm danh</a>
          </div>
        @empty
          <p class="text-muted p-3 mb-0">Chưa có buổi sắp tới.</p>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="portal-panel">
      <div class="portal-panel__head">Lớp của tôi</div>
      <div class="portal-panel__body">
        @forelse($classes as $class)
          <div class="portal-row">
            <div class="portal-row__main">
              <strong>{{ $class->code }} — {{ $class->name }}</strong>
              <div class="portal-row__meta">{{ $class->course?->title }} · {{ count($class->student_ids ?? []) }} HV</div>
            </div>
            <a href="{{ route('teacher.classes.show', $class) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
          </div>
        @empty
          <p class="text-muted p-3 mb-0">Chưa được phân công lớp.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
