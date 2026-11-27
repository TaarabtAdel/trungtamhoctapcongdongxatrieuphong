@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa nhân sự' : 'Thêm nhân sự')
@section('page_title', $item->exists ? 'Sửa nhân sự' : 'Thêm nhân sự')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.staff.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  <a href="{{ route('staff.public') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trang công khai ↗</a>
@endsection

@section('content')
@php $groups = \App\Support\PublicSiteMap::staffGroups(); @endphp
<form method="post" action="{{ $item->exists ? route('admin.staff.update', $item) : route('admin.staff.store') }}" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="staff_name">Họ tên</label>
        <input id="staff_name" name="name" class="wp-title-input" value="{{ old('name', $item->name) }}" placeholder="Họ và tên" required autocomplete="off">
      </div>

      <x-wp-metabox title="Nhiệm vụ">
        <textarea name="duty" class="form-control" rows="8" placeholder="Mô tả nhiệm vụ, phạm vi phụ trách…">{{ old('duty', $item->duty) }}</textarea>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        <div class="form-group">
          <label>Thứ tự hiển thị</label>
          <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
        </div>
        <div class="wp-publish-actions">
          <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu nhân sự</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Thông tin">
        <div class="form-group"><label>Chức vụ</label><input name="position" class="form-control" value="{{ old('position', $item->position) }}"></div>
        <div class="form-group">
          <label>Nhóm</label>
          <select name="group_key" class="form-control select2">
            @foreach($groups as $key => $label)
              <option value="{{ $key }}" @selected(old('group_key', $item->group_key) == $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group mb-0"><label>Điện thoại</label><input name="phone" class="form-control" value="{{ old('phone', $item->phone) }}"></div>
      </x-wp-metabox>
    </aside>
  </div>
</form>
@endsection
