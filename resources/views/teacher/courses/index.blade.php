@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Khóa học')
@section('crumb', 'Khóa học & bài giảng')
@section('content')
<div class="portal-welcome"><h1>Khóa học & bài giảng</h1><p>Chỉ các khóa bạn phụ trách.</p></div>
@forelse($courses as $course)
  <div class="portal-panel">
    <div class="portal-panel__body--pad d-flex justify-content-between flex-wrap" style="gap:.75rem">
      <div>
        <h5 class="mb-1">{{ $course->title }}</h5>
        <div class="text-muted small">{{ count($course->lessons ?? []) }} bài · {{ $course->published ? 'Đã xuất bản' : 'Nháp' }}</div>
      </div>
      <a href="{{ route('teacher.courses.edit', $course) }}" class="btn btn-sm btn-primary">Sửa bài giảng</a>
    </div>
  </div>
@empty
  <div class="portal-panel"><div class="portal-panel__body--pad text-muted">Chưa có khóa học được gán.</div></div>
@endforelse
@endsection
