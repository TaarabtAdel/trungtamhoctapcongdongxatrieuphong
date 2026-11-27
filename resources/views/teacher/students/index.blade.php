@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Học viên')
@section('crumb', 'Học viên')
@section('content')
<div class="portal-welcome"><h1>Học viên</h1><p>Học viên trong các lớp bạn phụ trách.</p></div>
<form method="get" class="mb-3">
  <div class="input-group" style="max-width:420px">
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Tìm tên, thôn, SĐT…">
    <div class="input-group-append"><button class="btn btn-outline-secondary">Tìm</button></div>
  </div>
</form>
<div class="portal-panel">
  <div class="table-responsive">
    <table class="table table-sm table-data mb-0">
      <thead class="thead-light"><tr><th>Họ tên</th><th>Địa chỉ</th><th>SĐT</th><th>Lớp</th></tr></thead>
      <tbody>
      @forelse($students as $s)
        <tr>
          <td>{{ $s->name }}</td>
          <td>{{ $s->village }}</td>
          <td>{{ $s->phone }}</td>
          <td>{{ implode(', ', $classMap[$s->id] ?? []) }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted py-3">Không có học viên.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
