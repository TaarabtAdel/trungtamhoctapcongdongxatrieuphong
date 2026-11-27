@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa học liệu' : 'Thêm học liệu')
@section('page_title', $item->exists ? 'Sửa học liệu' : 'Thêm học liệu')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.library.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($item->exists && $item->slug)
    <a href="{{ route('library.show', $item) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
<form method="post" action="{{ $item->exists ? route('admin.library.update', $item) : route('admin.library.store') }}" enctype="multipart/form-data" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="lib_title">Tiêu đề</label>
        <input id="lib_title" name="title" class="wp-title-input" value="{{ old('title', $item->title) }}" placeholder="Nhập tiêu đề học liệu" required autocomplete="off">
      </div>

      <x-wp-metabox title="Mô tả" :flush="true">
        <textarea name="description" class="form-control rich-editor rich-editor--cms" rows="14">{{ old('description', $item->description) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="File &amp; liên kết">
        <div class="form-group">
          <label>File đính kèm</label>
          <input type="file" name="file" class="form-control-file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.mp3,.mp4,.webm,image/*">
          @if($item->file_path)
            <div class="small mt-2">
              Hiện có:
              <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank" rel="noopener">{{ $item->file_path }}</a>
              @if($item->file_size) · {{ $item->file_size }} @endif
            </div>
          @endif
          <small class="form-text text-muted">PDF, Office, ảnh, audio/video… tối đa ~50MB.</small>
        </div>
        <div class="form-group mb-0">
          <label>URL ngoài</label>
          <input name="external_url" class="form-control" value="{{ old('external_url', $item->external_url) }}" placeholder="https://…">
        </div>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        @if($item->exists)
          <div class="wp-publish-meta small text-muted mb-3">
            <div>Tạo: {{ $item->created_at?->format('d/m/Y H:i') }}</div>
            <div>Lượt xem: {{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</div>
          </div>
        @endif
        <div class="wp-publish-actions">
          <a href="{{ route('admin.library.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu học liệu</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group">
          <label>Loại</label>
          <select name="type" class="form-control select2">
            @foreach(\App\Support\AdminLabels::libraryTypes() as $t => $label)
              <option value="{{ $t }}" @selected(old('type',$item->type)==$t)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <div class="d-flex justify-content-between align-items-center">
            <label class="mb-0">Danh mục</label>
            <a href="{{ route('admin.library-categories.index') }}" class="small" target="_blank" rel="noopener">Quản lý</a>
          </div>
          <select name="library_category_id" class="form-control select2" data-placeholder="Chọn danh mục">
            <option value="">—</option>
            @foreach($categories ?? [] as $cat)
              <option value="{{ $cat->id }}" @selected(old('library_category_id', $item->library_category_id)==$cat->id)>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group"><label>Định dạng</label><input name="format" class="form-control" value="{{ old('format', $item->format) }}"></div>
        <div class="form-group"><label>Tác giả</label><input name="author" class="form-control" value="{{ old('author', $item->author) }}"></div>
        <div class="form-group">
          <label>Ảnh bìa (URL)</label>
          <input name="cover_image" class="form-control" value="{{ old('cover_image', $item->cover_image) }}" placeholder="https://…">
        </div>
        <div class="form-group mb-0">
          <label>Khóa học liên quan</label>
          <select name="course_id" class="form-control select2">
            <option value="">—</option>
            @foreach($courses ?? [] as $c)
              <option value="{{ $c->id }}" @selected(old('course_id',$item->course_id)==$c->id)>{{ $c->title }}</option>
            @endforeach
          </select>
        </div>
      </x-wp-metabox>
    </aside>
  </div>
</form>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.tthtcdInitEditor) {
    tthtcdInitEditor('textarea.rich-editor--cms', { height: 720, min_height: 720, max_height: 1400 });
  }
});
</script>
@endpush
