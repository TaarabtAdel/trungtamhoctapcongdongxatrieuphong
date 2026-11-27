@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Điểm danh buổi')
@section('crumb', 'Điểm danh')
@section('content')
<div class="portal-welcome">
  <h1>Điểm danh · {{ optional($session->session_date)->format('d/m/Y') }}</h1>
  <p>{{ $session->classRoom?->code }} — {{ $session->classRoom?->name }}</p>
</div>
<form method="post" action="{{ route('teacher.attendance.update', $session) }}">
  @csrf @method('PUT')
  <div class="form-group">
    <label>Chủ đề buổi học</label>
    <input name="topic" class="form-control" value="{{ old('topic', $session->topic) }}">
  </div>
  <div class="mb-2">
    <button type="button" class="btn btn-sm btn-outline-success" id="mark-all-present">Tất cả có mặt</button>
  </div>
  <div class="portal-panel">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr><th>Học viên</th><th>Có mặt</th><th>Muộn</th><th>Vắng</th></tr></thead>
        <tbody>
        @foreach($students as $s)
          @php $mark = old('attendance.'.$s->id, $session->attendance[$s->id] ?? $session->attendance[(string)$s->id] ?? 'co-mat'); @endphp
          <tr>
            <td>{{ $s->name }} <span class="text-muted small">{{ $s->village }}</span></td>
            @foreach(['co-mat','muon','vang'] as $m)
              <td><input type="radio" class="att-radio" name="attendance[{{ $s->id }}]" value="{{ $m }}" @checked($mark===$m)></td>
            @endforeach
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <button class="btn btn-primary">Lưu điểm danh</button>
  <a href="{{ route('teacher.attendance.index', ['class_id' => $session->class_id]) }}" class="btn btn-outline-secondary">Hủy</a>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('mark-all-present')?.addEventListener('click', function () {
  document.querySelectorAll('input.att-radio[value="co-mat"]').forEach(function (el) { el.checked = true; });
});
</script>
@endpush
