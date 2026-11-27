@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa nhóm chương trình' : 'Thêm nhóm chương trình')
@section('page_title', $item->exists ? 'Sửa nhóm chương trình' : 'Thêm nhóm chương trình')
@section('page_actions')
  <a href="{{ route('admin.program-groups.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
@endsection

@section('content')
<form method="post"
      action="{{ $item->exists ? route('admin.program-groups.update', $item) : route('admin.program-groups.store') }}"
      class="wp-edit">
  @csrf
  @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-metabox">
        <div class="wp-metabox__head">Thông tin nhóm</div>
        <div class="wp-metabox__body">
          <div class="form-group">
            <label>Tên đầy đủ *</label>
            <input name="title" class="form-control" value="{{ old('title', $item->title) }}" required maxlength="255">
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Tên ngắn</label>
              <input name="short_title" class="form-control" value="{{ old('short_title', $item->short_title) }}" maxlength="120">
            </div>
            <div class="form-group col-md-6">
              <label>Slug</label>
              <input name="slug" class="form-control" value="{{ old('slug', $item->slug) }}" placeholder="Để trống sẽ tự sinh">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Icon</label>
              <input name="icon" class="form-control" value="{{ old('icon', $item->icon) }}" placeholder="school">
            </div>
            <div class="form-group col-md-4">
              <label>Màu CSS</label>
              <input name="color" class="form-control" value="{{ old('color', $item->color) }}" placeholder="linear-gradient(...)">
            </div>
            <div class="form-group col-md-4">
              <label>Thứ tự</label>
              <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order) }}">
            </div>
          </div>
          <div class="form-group mb-0">
            <label>Mô tả</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $item->description) }}</textarea>
          </div>
        </div>
      </div>
    </div>
    <aside class="wp-edit__side">
      <div class="wp-metabox wp-metabox--publish">
        <div class="wp-metabox__head">Lưu</div>
        <div class="wp-metabox__body">
          <div class="wp-publish-actions">
            <a href="{{ route('admin.program-groups.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
            <button class="btn btn-primary btn-sm" type="submit">{{ $item->exists ? 'Cập nhật' : 'Thêm nhóm' }}</button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</form>
@endsection
