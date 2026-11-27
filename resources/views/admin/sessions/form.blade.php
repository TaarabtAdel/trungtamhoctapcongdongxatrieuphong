@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa điểm danh' : 'Thêm buổi học')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.sessions.update', $item) : route('admin.sessions.store') }}">
@csrf @if($item->exists) @method('PUT') @endif
@if(!empty($returnClassId))
  <input type="hidden" name="return_class_id" value="{{ $returnClassId }}">
@endif
<div class="card card-panel"><div class="card-header">Buổi học / điểm danh</div><div class="card-body">
  <div class="form-row">
    <div class="form-group col-md-6"><label>Lớp *</label>
      <select name="class_id" class="form-control select2" required id="session-class-id">
        @foreach($classes as $c)
          <option value="{{ $c->id }}" @selected(old('class_id',$item->class_id)==$c->id)>{{ $c->code }} — {{ $c->name }}</option>
        @endforeach
      </select></div>
    <div class="form-group col-md-3"><label>Ngày *</label>
      <input type="date" name="session_date" class="form-control" value="{{ old('session_date', optional($item->session_date)->format('Y-m-d') ?? $item->session_date) }}" required></div>
    <div class="form-group col-md-3"><label>Chủ đề</label>
      <input name="topic" class="form-control" value="{{ old('topic',$item->topic) }}"></div>
  </div>
  @if(!empty($students) && $students->count())
  <h6 class="mt-3">Điểm danh học viên</h6>
  <div class="table-responsive">
  <table class="table table-sm table-data">
    <thead class="thead-light"><tr><th>Học viên</th><th>Có mặt</th><th>Vắng</th><th>Muộn</th></tr></thead>
    <tbody>
    @foreach($students as $s)
      @php
        $mark = old('attendance.'.$s->id, $item->attendance[$s->id] ?? $item->attendance[(string)$s->id] ?? 'co-mat');
      @endphp
      <tr>
        <td>{{ $s->name }} <span class="text-muted small">{{ $s->village }}</span></td>
        @foreach(['co-mat','vang','muon'] as $m)
          <td><input type="radio" name="attendance[{{ $s->id }}]" value="{{ $m }}" @checked($mark===$m)></td>
        @endforeach
      </tr>
    @endforeach
    </tbody>
  </table>
  </div>
  @elseif($item->exists || old('class_id',$item->class_id))
    <p class="text-muted small mb-0">Lớp chưa có học viên — cập nhật danh sách ở tab Học viên của lớp trước.</p>
  @else
    <p class="text-muted small mb-0">Chọn lớp có học viên rồi lưu — hoặc vào từ trang lớp để điểm danh ngay.</p>
  @endif
</div></div>
<div class="mt-3">
  <button class="btn btn-primary">Lưu điểm danh</button>
  @if(!empty($returnClassId))
    <a href="{{ route('admin.classes.edit', ['class' => $returnClassId, 'tab' => 'diem-danh']) }}" class="btn btn-outline-secondary">Về lớp</a>
  @endif
</div>
</form>
@endsection
