@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa Học viên' : 'Thêm Học viên')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.students.update', $item) : route('admin.students.store') }}">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="card card-panel"><div class="card-header">Học viên</div><div class="card-body">

<div class="form-group"><label>Họ tên *</label><input name="name" class="form-control" value="{{ old('name', $item->name) }}" required></div>
<div class="form-row">
<div class="form-group col-md-4"><label>Giới tính</label><select name="gender" class="form-control select2"><option value="Nam" @selected(old('gender',$item->gender)=='Nam')>Nam</option><option value="Nữ" @selected(old('gender',$item->gender)=='Nữ')>Nữ</option></select></div>
<div class="form-group col-md-4"><label>Năm sinh</label><input type="number" name="birth_year" class="form-control" value="{{ old('birth_year', $item->birth_year) }}"></div>
<div class="form-group col-md-4"><label>Điện thoại</label><input name="phone" class="form-control" value="{{ old('phone', $item->phone) }}" placeholder="Dùng để đăng nhập"></div>
</div>
<div class="form-group">
  <label>Địa chỉ</label>
  <input name="village" class="form-control" value="{{ old('village', $item->village) }}" placeholder="Số nhà, đường, thôn / tổ dân phố…">
</div>
<div class="form-group">
  <label>Ngày tham gia</label>
  <input type="date" name="joined_at" class="form-control" style="max-width:220px" value="{{ old('joined_at', optional($item->joined_at)->format('Y-m-d')) }}">
</div>

  </div></div>

  <div class="card card-panel">
    <div class="card-header">Tài khoản đăng nhập</div>
    <div class="card-body">
      <p class="text-muted small">Đăng nhập bằng <strong>email</strong> hoặc <strong>số điện thoại</strong>. Cần có email để tạo tài khoản và đặt lại mật khẩu.</p>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $item->email) }}" placeholder="hocvien@example.com">
        </div>
        <div class="form-group col-md-6">
          <label>Mật khẩu {{ $item->exists ? '(để trống nếu giữ nguyên)' : '(để trống sẽ tự tạo)' }}</label>
          <input type="password" name="password" class="form-control" autocomplete="new-password" minlength="8">
        </div>
      </div>
      <div class="form-check">
        <input type="hidden" name="create_account" value="0">
        <input type="checkbox" class="form-check-input" id="create_account" name="create_account" value="1" @checked(old('create_account', true))>
        <label class="form-check-label" for="create_account">Đồng bộ tài khoản cổng học viên (khi có email)</label>
      </div>
      <div class="form-check">
        <input type="hidden" name="notify_email" value="0">
        <input type="checkbox" class="form-check-input" id="notify_email" name="notify_email" value="1" @checked(old('notify_email', true))>
        <label class="form-check-label" for="notify_email">Gửi email thông báo tài khoản / mật khẩu</label>
      </div>
    </div>
  </div>

  <button class="btn btn-primary">Lưu</button>
  <a href="{{ route('admin.students.index') }}" class="btn btn-link">Hủy</a>
</form>
@endsection
