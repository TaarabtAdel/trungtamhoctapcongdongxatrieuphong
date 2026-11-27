@extends('admin.layouts.app')
@section('title', 'Xử lý đăng ký')
@section('page_title', 'Duyệt đăng ký học')
@section('page_subtitle', collect([$item->full_name, $item->phone, $item->email])->filter()->implode(' · '))
@section('page_actions')
  <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
@endsection

@section('content')
@php
  $modeLabels = \App\Support\AdminLabels::learningModes();
  $statusLabels = ['moi' => 'Mới', 'da-lien-he' => 'Đã liên hệ', 'da-xep-lop' => 'Đã xếp lớp', 'tu-choi' => 'Từ chối'];
@endphp

<div class="row">
  <div class="col-lg-5 mb-3">
    <div class="card card-panel h-100 mb-0">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Thông tin người đăng ký</span>
        @include('admin.partials.status-badge', ['status' => $item->status])
      </div>
      <div class="card-body">
        <p class="mb-2"><strong>{{ $item->full_name }}</strong></p>
        <ul class="mb-0 pl-3">
          <li>Điện thoại: <a href="tel:{{ preg_replace('/\s+/', '', $item->phone) }}">{{ $item->phone }}</a></li>
          <li>Email:
            @if($item->email)
              <a href="mailto:{{ $item->email }}">{{ $item->email }}</a>
            @else
              <em class="text-muted">Không có</em>
            @endif
          </li>
          @if($item->birth_year)<li>Năm sinh: {{ $item->birth_year }}</li>@endif
          @if($item->village)<li>Địa chỉ: {{ $item->village }}</li>@endif
          <li>Chủ đề: {{ $item->topic ?: '—' }}</li>
          <li>Khóa quan tâm: {{ $item->course?->title ?: '—' }}</li>
          <li>Hình thức: {{ $modeLabels[$item->preferred_mode] ?? ($item->preferred_mode ?: '—') }}</li>
          <li>Thời gian: {{ $item->preferred_time ?: '—' }}</li>
          <li>Gửi lúc: {{ $item->created_at?->format('d/m/Y H:i') }}</li>
        </ul>
        @if($item->student)
          <hr>
          <p class="mb-0 small">Hồ sơ học viên: <a href="{{ route('admin.students.edit', $item->student) }}">{{ $item->student->name }}</a></p>
        @endif
        @if($item->classRoom)
          <p class="mb-0 small mt-2">Đã xếp lớp: <a href="{{ route('admin.classes.edit', $item->classRoom) }}">{{ $item->classRoom->name }}</a></p>
        @endif
      </div>
    </div>
  </div>

  <div class="col-lg-7 mb-3">
    <form method="post" action="{{ route('admin.registrations.update', $item) }}" class="mb-3">
      @csrf @method('PUT')
      <div class="card card-panel mb-0">
        <div class="card-header">Cập nhật trạng thái</div>
        <div class="card-body">
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Trạng thái</label>
              <select name="status" class="form-control select2">
                @foreach($statusLabels as $s => $label)
                  <option value="{{ $s }}" @selected($item->status === $s)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-6">
              <label>Khóa học liên quan</label>
              <select name="course_id" class="form-control select2">
                <option value="">—</option>
                @foreach($courses as $c)
                  <option value="{{ $c->id }}" @selected($item->course_id == $c->id)>{{ $c->title }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-group mb-3">
            <label>Ghi chú nội bộ</label>
            <textarea name="note" class="form-control" rows="3">{{ $item->note }}</textarea>
          </div>
          <button class="btn btn-outline-primary" type="submit">Lưu trạng thái</button>
        </div>
      </div>
    </form>

    <form method="post" action="{{ route('admin.registrations.enroll', $item) }}">
      @csrf
      <div class="card card-panel mb-0">
        <div class="card-header">Duyệt và xếp vào lớp</div>
        <div class="card-body">
          <p class="small text-muted">Hệ thống sẽ tạo / gắn hồ sơ học viên theo SĐT, thêm vào sĩ số lớp và đánh dấu đăng ký <strong>Đã xếp lớp</strong>.</p>
          <div class="form-group">
            <label>Chọn lớp *</label>
            <select name="class_id" class="form-control select2" required data-placeholder="Chọn lớp đang mở">
              <option value="">— Chọn lớp —</option>
              @foreach($classes as $class)
                @php $count = count($class->student_ids ?? []); @endphp
                <option value="{{ $class->id }}" @selected($item->class_id == $class->id)>
                  {{ $class->name }}
                  @if($class->course) · {{ $class->course->title }} @endif
                  · {{ $count }}{{ $class->capacity ? '/'.$class->capacity : '' }} HV
                  · {{ \App\Support\AdminLabels::classStatus($class->status) }}
                </option>
              @endforeach
            </select>
          </div>
          @if($classes->isEmpty())
            <div class="alert alert-warning">Chưa có lớp đang mở. Hãy <a href="{{ route('admin.classes.create') }}">tạo lớp học</a> trước.</div>
          @endif
          <div class="form-group">
            <label>Ghi chú khi xếp lớp (tuỳ chọn)</label>
            <textarea name="note" class="form-control" rows="2" placeholder="Ví dụ: Ưu tiên buổi tối">{{ $item->note }}</textarea>
          </div>
          <button class="btn btn-primary" type="submit" @disabled($classes->isEmpty())>
            {{ $item->status === 'da-xep-lop' ? 'Xếp lại vào lớp đã chọn' : 'Duyệt & xếp vào lớp' }}
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
