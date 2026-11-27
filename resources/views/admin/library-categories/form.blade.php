@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa danh mục thư viện' : 'Thêm danh mục thư viện')
@section('page_title', $item->exists ? 'Sửa danh mục thư viện' : 'Thêm danh mục thư viện')
@section('page_actions')
  <a href="{{ route('admin.library-categories.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
@endsection

@section('content')
<form method="post"
      action="{{ $item->exists ? route('admin.library-categories.update', $item) : route('admin.library-categories.store') }}"
      class="wp-edit">
  @csrf
  @if($item->exists) @method('PUT') @endif
  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-metabox">
        <div class="wp-metabox__head">Thông tin</div>
        <div class="wp-metabox__body">
          <div class="form-group">
            <label>Tên danh mục *</label>
            <input name="name" class="form-control" value="{{ old('name', $item->name) }}" required maxlength="160">
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Slug</label>
              <input name="slug" class="form-control" value="{{ old('slug', $item->slug) }}" placeholder="Để trống sẽ tự sinh">
            </div>
            <div class="form-group col-md-3">
              <label>ID sachweb (idbook)</label>
              <input name="external_id" class="form-control" value="{{ old('external_id', $item->external_id) }}" placeholder="VD: 2">
            </div>
            <div class="form-group col-md-3">
              <label>Thứ tự</label>
              <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order) }}">
            </div>
          </div>
          <div class="form-check">
            <input type="checkbox" class="form-check-input" name="published" value="1" id="libcat_pub" @checked(old('published', $item->published))>
            <label class="form-check-label" for="libcat_pub">Hiển thị công khai</label>
          </div>
        </div>
      </div>
    </div>
    <aside class="wp-edit__side">
      <div class="wp-metabox wp-metabox--publish">
        <div class="wp-metabox__head">Lưu</div>
        <div class="wp-metabox__body">
          <div class="wp-publish-actions">
            <a href="{{ route('admin.library-categories.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
            <button class="btn btn-primary btn-sm" type="submit">{{ $item->exists ? 'Cập nhật' : 'Thêm' }}</button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</form>
@endsection
