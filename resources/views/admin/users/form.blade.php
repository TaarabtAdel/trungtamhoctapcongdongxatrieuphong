@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa người dùng' : 'Thêm người dùng')
@section('content')
<form method="post" action="{{ $item->exists ? route('admin.users.update', $item) : route('admin.users.store') }}">
@csrf @if($item->exists) @method('PUT') @endif
<div class="card card-panel"><div class="card-body">
  <div class="form-row">
    <div class="form-group col-md-6"><label>Tên *</label><input name="name" class="form-control" value="{{ old('name',$item->name) }}" required></div>
    <div class="form-group col-md-6"><label>Tên hiển thị</label><input name="display_name" class="form-control" value="{{ old('display_name',$item->display_name) }}"></div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-6"><label>Email *</label><input type="email" name="email" class="form-control" value="{{ old('email',$item->email) }}" required></div>
    <div class="form-group col-md-3"><label>Điện thoại</label><input name="phone" class="form-control" value="{{ old('phone',$item->phone) }}"></div>
    <div class="form-group col-md-3"><label>Vai trò</label>
      @php $roleLabels = config('tthtcd.role_labels', []); @endphp
      <select name="role" class="form-control select2">
        @foreach(config('tthtcd.roles', ['admin','reviewer','teacher','student']) as $r)
          <option value="{{ $r }}" @selected(old('role',$item->role)==$r)>{{ $roleLabels[$r] ?? $r }}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="form-group"><label>Mật khẩu {{ $item->exists ? '(để trống nếu giữ nguyên)' : '*' }}</label><input type="password" name="password" class="form-control" {{ $item->exists ? '' : 'required' }}></div>
</div></div>
<button class="btn btn-primary">Lưu</button>
</form>
@endsection
