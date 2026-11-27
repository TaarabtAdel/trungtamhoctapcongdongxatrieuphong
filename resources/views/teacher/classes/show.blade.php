@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', $class->code)
@section('crumb', 'Lớp học')
@section('content')
<div class="portal-welcome">
  <h1>{{ $class->code }} — {{ $class->name }}</h1>
  <p>{{ $class->course?->title }} · {{ $class->location }}</p>
</div>
<div class="portal-panel">
  <div class="portal-panel__head">Học viên ({{ $students->count() }})</div>
  <div class="table-responsive">
    <table class="table table-sm table-data mb-0">
      <thead class="thead-light"><tr><th>Họ tên</th><th>Địa chỉ</th><th>SĐT</th><th>Chuyên cần</th></tr></thead>
      <tbody>
      @forelse($students as $s)
        <tr>
          <td>{{ $s->name }}</td>
          <td>{{ $s->village }}</td>
          <td>{{ $s->phone }}</td>
          <td>{{ isset($rates[$s->id]) && $rates[$s->id] !== null ? $rates[$s->id].'%' : '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-muted text-center py-3">Chưa có học viên.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<a href="{{ route('teacher.classes.index') }}" class="btn btn-outline-secondary btn-sm">← Danh sách lớp</a>
@endsection
