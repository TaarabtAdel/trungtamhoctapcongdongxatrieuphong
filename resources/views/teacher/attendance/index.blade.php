@extends('portal.layouts.app', ['portal' => 'teacher'])
@section('title', 'Điểm danh')
@section('crumb', 'Điểm danh')
@section('content')
<div class="portal-welcome"><h1>Điểm danh</h1><p>Chọn lớp và buổi học để ghi nhận chuyên cần.</p></div>
<form method="get" class="mb-3">
  <div class="form-row align-items-end">
    <div class="form-group col-md-6 mb-2">
      <label>Lớp</label>
      <select name="class_id" class="form-control" onchange="this.form.submit()">
        @foreach($classes as $c)
          <option value="{{ $c->id }}" @selected($classId==$c->id)>{{ $c->code }} — {{ $c->name }}</option>
        @endforeach
      </select>
    </div>
  </div>
</form>
<div class="portal-panel">
  <div class="portal-panel__head">Buổi học</div>
  <div class="portal-panel__body">
    @forelse($sessions as $sess)
      @php $marked = !empty($sess->attendance); @endphp
      <div class="portal-row">
        <div class="portal-row__main">
          <strong>{{ optional($sess->session_date)->format('d/m/Y') }}</strong>
          <div class="portal-row__meta">{{ $sess->topic ?: '—' }} · {{ $marked ? 'Đã điểm danh' : 'Chưa điểm danh' }}</div>
        </div>
        <a href="{{ route('teacher.attendance.edit', $sess) }}" class="btn btn-sm {{ $marked ? 'btn-outline-primary' : 'btn-primary' }}">
          {{ $marked ? 'Sửa' : 'Điểm danh' }}
        </a>
      </div>
    @empty
      <p class="text-muted p-3 mb-0">Chưa có buổi học cho lớp này.</p>
    @endforelse
  </div>
</div>
@endsection
