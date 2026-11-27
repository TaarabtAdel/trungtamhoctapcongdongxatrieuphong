@extends('admin.layouts.app')
@section('title', $site->exists ? 'Sửa di tích' : 'Thêm di tích')
@section('page_title', $site->exists ? 'Sửa di tích' : 'Thêm di tích')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.heritage.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($site->exists)
    <a href="{{ route('heritage.show', $site) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
@php
  $articleText = old('article', is_array($site->article) ? implode("\n", $site->article) : '');
  $tipsText = old('visit_tips', is_array($site->visit_tips) ? implode("\n", $site->visit_tips) : '');
@endphp
<form method="post" action="{{ $site->exists ? route('admin.heritage.update', $site) : route('admin.heritage.store') }}" class="wp-edit" enctype="multipart/form-data">
  @csrf @if($site->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="heritage_name">Tên di tích</label>
        <input id="heritage_name" name="name" class="wp-title-input" value="{{ old('name', $site->name) }}" placeholder="Tên di tích" required autocomplete="off">
      </div>

      <x-wp-metabox title="Tóm tắt">
        <textarea name="summary" class="form-control" rows="3">{{ old('summary', $site->summary) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Bài giới thiệu" :flush="true">
        <textarea name="article" class="form-control rich-editor rich-editor--cms" rows="16">{{ $articleText }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Gợi ý tham quan">
        <textarea name="visit_tips" class="form-control" rows="5" placeholder="Mỗi dòng một ý">{{ $tipsText }}</textarea>
        <small class="form-text text-muted mb-0">Mỗi dòng một gợi ý.</small>
      </x-wp-metabox>

      <x-wp-metabox title="Ghi chú nội bộ">
        <textarea name="note" class="form-control" rows="2">{{ old('note', $site->note) }}</textarea>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        @if($site->exists)
          <div class="wp-publish-meta small text-muted mb-3">
            <div>Tạo: {{ $site->created_at?->format('d/m/Y H:i') }}</div>
            <div>Lượt xem: {{ number_format((int) ($site->views ?? 0), 0, ',', '.') }}</div>
          </div>
        @endif
        <div class="wp-publish-actions">
          <a href="{{ route('admin.heritage.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu di tích</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Ảnh bìa">
        @if($site->cover_image)
          <div class="mb-2">
            <img src="{{ $site->coverUrl() }}" alt="{{ $site->name }}" style="max-width:100%;height:auto;border-radius:4px">
          </div>
        @endif
        <input type="file" name="cover_file" class="form-control-file" accept="image/*">
        <small class="form-text text-muted mb-0">JPG/PNG/WebP, tối đa 5MB.</small>
      </x-wp-metabox>

      <x-wp-metabox title="Hồ sơ">
        <div class="form-group"><label>Mã *</label><input name="code" class="form-control" value="{{ old('code', $site->code) }}" required></div>
        <div class="form-group"><label>Địa điểm</label><input name="location" class="form-control" value="{{ old('location', $site->location) }}"></div>
        <div class="form-group"><label>Cấp xếp hạng</label><input name="rank" class="form-control" value="{{ old('rank', $site->rank) }}" placeholder="Quốc gia đặc biệt / Quốc gia / Cấp tỉnh"></div>
        <div class="form-group"><label>Loại hình</label><input name="kind" class="form-control" value="{{ old('kind', $site->kind) }}" placeholder="Lịch sử / Kiến trúc nghệ thuật / Khảo cổ"></div>
        <div class="form-group"><label>Quyết định xếp hạng</label><input name="decision" class="form-control" value="{{ old('decision', $site->decision) }}"></div>
        <div class="form-group"><label>Cấp quản lý</label><input name="managed_by" class="form-control" value="{{ old('managed_by', $site->managed_by) }}" placeholder="UBND xã / UBND huyện / UBND tỉnh"></div>
        <div class="form-group mb-0"><label>Thứ tự</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $site->sort_order ?? 0) }}" min="0"></div>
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
