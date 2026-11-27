@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa văn bản' : 'Thêm văn bản')
@section('page_title', $item->exists ? 'Sửa văn bản' : 'Thêm văn bản')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.documents.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($item->exists && $item->slug)
    <a href="{{ route('documents.show', $item) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
<form method="post" action="{{ $item->exists ? route('admin.documents.update', $item) : route('admin.documents.store') }}" enctype="multipart/form-data" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="doc_title">Tiêu đề</label>
        <input id="doc_title" name="title" class="wp-title-input" value="{{ old('title', $item->title) }}" placeholder="Nhập tiêu đề văn bản" required autocomplete="off">
      </div>

      <x-wp-metabox title="Mô tả" :flush="true">
        <textarea name="summary" class="form-control rich-editor rich-editor--cms" rows="14" placeholder="Mô tả chi tiết văn bản">{{ old('summary', $item->summary) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Nguồn &amp; file đính kèm">
        <div class="form-group">
          <label>URL nguồn / tải ngoài</label>
          <input name="external_url" class="form-control" value="{{ old('external_url', $item->external_url) }}" placeholder="https://…">
        </div>
        <div class="form-group mb-0">
          <label>File đính kèm</label>
          <input type="file" name="file" class="form-control-file">
          @if($item->file_path)
            <div class="small mt-1 text-muted">Hiện có: {{ $item->file_path }}</div>
          @endif
        </div>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        @if($item->exists)
          <div class="wp-publish-meta small text-muted mb-3">
            <div>Tạo: {{ $item->created_at?->format('d/m/Y H:i') }}</div>
            <div>Sửa: {{ $item->updated_at?->format('d/m/Y H:i') }}</div>
            <div>Lượt xem: {{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</div>
          </div>
        @endif
        <div class="wp-publish-actions">
          <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu văn bản</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group"><label>Số hiệu</label><input name="code" class="form-control" value="{{ old('code', $item->code) }}"></div>
        <div class="form-group"><label>Loại</label><input name="doc_type" class="form-control" value="{{ old('doc_type', $item->doc_type) }}"></div>
        <div class="form-group"><label>Cấp</label><input name="level" class="form-control" value="{{ old('level', $item->level) }}"></div>
        <div class="form-group"><label>Ngày ban hành</label><input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', optional($item->issue_date)->format('Y-m-d')) }}"></div>
        <div class="form-group mb-0"><label>Cơ quan ban hành</label><input name="issuer" class="form-control" value="{{ old('issuer', $item->issuer) }}"></div>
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
