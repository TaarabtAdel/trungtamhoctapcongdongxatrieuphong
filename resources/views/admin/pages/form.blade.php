@extends('admin.layouts.app')
@section('title', $page->exists ? 'Sửa trang' : 'Thêm trang')
@section('page_title', $page->exists ? 'Sửa trang' : 'Thêm trang')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($page->exists && $page->published && $page->publicUrl())
    <a href="{{ $page->publicUrl() }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
@php
  $isLinks = old('body_type', $page->body_type) === 'links';
  $linksText = old('links_text');
  if ($linksText === null) {
      $linksText = collect($page->links ?? [])->map(function ($l) {
          return trim(($l['title'] ?? '').' | '.($l['url'] ?? '').' | '.($l['blurb'] ?? ''), ' |');
      })->implode("\n");
  }
@endphp

<form method="post"
      action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
      class="wp-edit"
      id="pageEditForm">
  @csrf
  @if ($page->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="page_title">Tiêu đề</label>
        <input id="page_title"
               name="title"
               class="wp-title-input"
               value="{{ old('title', $page->title) }}"
               placeholder="Nhập tiêu đề trang"
               required
               autocomplete="off">
      </div>

      <div class="wp-permalink">
        <strong>Đường dẫn công khai:</strong>
        @if($page->exists && $page->path)
          <span class="wp-permalink__slug" style="border:0;background:transparent;padding:0">{{ url($page->path) }}</span>
          @if($page->publicUrl())
            <a class="wp-permalink__view" href="{{ $page->publicUrl() }}" target="_blank" rel="noopener">Xem</a>
          @endif
        @else
          <span class="text-muted small">sẽ gắn `/trang/{slug}` nếu để trống path</span>
        @endif
      </div>

      <div id="pageHtmlBlock" style="{{ $isLinks ? 'display:none' : '' }}">
        <div class="wp-metabox">
          <div class="wp-metabox__head">Nội dung</div>
          <div class="wp-metabox__body wp-metabox__body--flush">
            <textarea name="content" class="form-control rich-editor rich-editor--cms" rows="16">{{ old('content', $page->content) }}</textarea>
          </div>
        </div>
      </div>

      <div id="pageLinksBlock" style="{{ $isLinks ? '' : 'display:none' }}">
        <x-wp-metabox title="Danh sách liên kết">
          <textarea name="links_text" class="form-control" rows="10" placeholder="Tiêu đề | URL | Mô tả ngắn">{{ $linksText }}</textarea>
          <small class="form-text text-muted mb-0">Mỗi dòng một link: <code>Tiêu đề | https://… | Mô tả</code></small>
        </x-wp-metabox>
      </div>
    </div>

    <aside class="wp-edit__side">
      <div class="wp-metabox wp-metabox--publish">
        <div class="wp-metabox__head">Xuất bản</div>
        <div class="wp-metabox__body">
          <div class="form-group">
            <div class="custom-control custom-checkbox">
              <input type="checkbox" class="custom-control-input" id="page_published" name="published" value="1" @checked(old('published', $page->published ?? true))>
              <label class="custom-control-label" for="page_published">Hiển thị trên web</label>
            </div>
          </div>
          <div class="form-group">
            <label>Thứ tự</label>
            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $page->sort_order ?? 0) }}" min="0">
          </div>
          <div class="wp-publish-actions">
            <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
            <button class="btn btn-primary btn-sm" type="submit">Lưu trang</button>
          </div>
        </div>
      </div>

      <x-wp-metabox title="Cấu hình">
        <div class="form-group">
          <label>Loại nội dung</label>
          <select name="body_type" id="page_body_type" class="form-control select2">
            <option value="html" @selected(old('body_type', $page->body_type) === 'html')>Nội dung HTML</option>
            <option value="links" @selected(old('body_type', $page->body_type) === 'links')>Danh sách liên kết</option>
          </select>
        </div>
        @if(! $page->is_system)
          <div class="form-group">
            <label>Slug</label>
            <input name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="tu-sinh-tu-tieu-de">
          </div>
          <div class="form-group mb-0">
            <label>Path (tuỳ chọn)</label>
            <input name="path" class="form-control" value="{{ old('path', $page->path) }}" placeholder="/trang/...">
          </div>
        @else
          <input type="hidden" name="path" value="{{ $page->path }}">
          <p class="small text-muted mb-0">Trang hệ thống — slug/path cố định (<code>{{ $page->slug }}</code>).</p>
        @endif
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
  var typeSelect = document.getElementById('page_body_type');
  var htmlBlock = document.getElementById('pageHtmlBlock');
  var linksBlock = document.getElementById('pageLinksBlock');
  function syncType() {
    var isLinks = (typeSelect.value || 'html') === 'links';
    if (htmlBlock) htmlBlock.style.display = isLinks ? 'none' : '';
    if (linksBlock) linksBlock.style.display = isLinks ? '' : 'none';
  }
  if (typeSelect) {
    $(typeSelect).on('change', syncType);
    typeSelect.addEventListener('change', syncType);
  }
});
</script>
@endpush
