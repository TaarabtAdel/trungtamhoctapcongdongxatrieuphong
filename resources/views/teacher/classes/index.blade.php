@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Lớp học')
@section('crumb', 'Lớp học')
@section('content')
<div class="portal-welcome"><h1>Lớp học</h1><p>Danh sách lớp được phân công (tạo/sửa lớp do quản trị viên).</p></div>
@forelse($classes as $class)
  @php $st = $stats[$class->id] ?? []; @endphp
  <div class="portal-panel">
    <div class="portal-panel__body--pad">
      <div class="d-flex flex-wrap justify-content-between" style="gap:.75rem">
        <div>
          <h5 class="mb-1">{{ $class->code }} — {{ $class->name }}</h5>
          <div class="text-muted small">{{ $class->course?->title }}</div>
          <div class="mt-2">
            <span class="portal-badge">{{ \App\Support\AdminLabels::mode($class->mode) }}</span>
            <span class="portal-badge">{{ \App\Support\AdminLabels::classStatus($class->status) }}</span>
          </div>
          <div class="small text-muted mt-2">
            {{ $st['students'] ?? 0 }} HV · {{ $st['sessions'] ?? 0 }} buổi
            · Chuyên cần {{ $st['attendance'] !== null ? $st['attendance'].'%' : '—' }}
            · {{ $class->location }} · {{ $class->start_time }}–{{ $class->end_time }}
          </div>
        </div>
        <div>
          <a href="{{ route('teacher.classes.show', $class) }}" class="btn btn-sm btn-outline-primary">Danh sách HV</a>
          <a href="{{ route('teacher.attendance.index', ['class_id' => $class->id]) }}" class="btn btn-sm btn-primary">Điểm danh</a>
        </div>
      </div>
    </div>
  </div>
@empty
  <div class="portal-panel"><div class="portal-panel__body--pad text-muted">Chưa có lớp.</div></div>
@endforelse
@endsection
