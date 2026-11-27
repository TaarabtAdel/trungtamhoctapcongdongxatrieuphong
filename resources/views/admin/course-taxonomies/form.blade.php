@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa phân loại' : 'Thêm phân loại')
@section('page_title', $item->exists ? 'Sửa phân loại' : 'Thêm phân loại')
@section('page_actions')
  <a href="{{ route('admin.course-taxonomies.index', ['kind' => $item->kind]) }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
@endsection

@section('content')
<form method="post"
      action="{{ $item->exists ? route('admin.course-taxonomies.update', $item) : route('admin.course-taxonomies.store') }}"
      class="wp-edit">
  @csrf
  @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-metabox">
        <div class="wp-metabox__head">Thông tin</div>
        <div class="wp-metabox__body">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Loại *</label>
              <select name="kind" class="form-control select2" required>
                @foreach($kindLabels as $k => $label)
                  <option value="{{ $k }}" @selected(old('kind', $item->kind) === $k)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-8">
              <label>Tên *</label>
              <input name="name" class="form-control" value="{{ old('name', $item->name) }}" required maxlength="120" placeholder="VD: CNTT - AI">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6 mb-0">
              <label>Slug</label>
              <input name="slug" class="form-control" value="{{ old('slug', $item->slug) }}" placeholder="Để trống sẽ tự sinh">
            </div>
            <div class="form-group col-md-3 mb-0">
              <label>Thứ tự</label>
              <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order) }}">
            </div>
            <div class="form-group col-md-3 mb-0 d-flex align-items-end">
              <div class="form-check mb-2">
                <input type="checkbox" class="form-check-input" name="published" value="1" id="tax_published" @checked(old('published', $item->published))>
                <label class="form-check-label" for="tax_published">Hiển thị công khai</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <aside class="wp-edit__side">
      <div class="wp-metabox wp-metabox--publish">
        <div class="wp-metabox__head">Lưu</div>
        <div class="wp-metabox__body">
          <div class="wp-publish-actions">
            <a href="{{ route('admin.course-taxonomies.index', ['kind' => $item->kind]) }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
            <button class="btn btn-primary btn-sm" type="submit">{{ $item->exists ? 'Cập nhật' : 'Thêm' }}</button>
          </div>
        </div>
      </div>
    </aside>
  </div>
</form>
@endsection
