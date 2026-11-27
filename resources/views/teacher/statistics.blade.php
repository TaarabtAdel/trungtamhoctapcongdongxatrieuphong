@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Thống kê')
@section('crumb', 'Thống kê')
@section('content')
<div class="portal-welcome"><h1>Thống kê</h1><p>Tiến độ học online và chuyên cần các lớp của bạn.</p></div>
<div class="portal-panel mb-3">
  <div class="portal-panel__head">Theo khóa học</div>
  <div class="table-responsive">
    <table class="table table-sm table-data mb-0">
      <thead class="thead-light"><tr><th>Khóa</th><th>HV ghi danh</th><th>TB tiến độ</th><th>Hoàn thành</th></tr></thead>
      <tbody>
      @forelse($rows as $r)
        <tr><td>{{ $r['title'] }}</td><td>{{ $r['learners'] }}</td><td>{{ $r['avgProgress'] }}%</td><td>{{ $r['completed'] }}</td></tr>
      @empty
        <tr><td colspan="4" class="text-muted text-center py-3">Chưa có dữ liệu.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="portal-panel">
  <div class="portal-panel__head">Theo lớp</div>
  <div class="table-responsive">
    <table class="table table-sm table-data mb-0">
      <thead class="thead-light"><tr><th>Lớp</th><th>HV</th><th>Buổi</th><th>Chuyên cần</th></tr></thead>
      <tbody>
      @forelse($classRows as $r)
        <tr>
          <td>{{ $r['code'] }} — {{ $r['name'] }}</td>
          <td>{{ $r['students'] }}</td>
          <td>{{ $r['sessions'] }}</td>
          <td>{{ $r['attendance'] !== null ? $r['attendance'].'%' : '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-muted text-center py-3">Chưa có dữ liệu.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
