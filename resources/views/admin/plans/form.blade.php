@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa kế hoạch' : 'Thêm kế hoạch')
@section('page_title', $item->exists ? 'Sửa kế hoạch' : 'Thêm kế hoạch')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.plans.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($item->exists && $item->slug && $item->published)
    <a href="{{ route('plan.show', $item) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
<form method="post" action="{{ $item->exists ? route('admin.plans.update', $item) : route('admin.plans.store') }}" enctype="multipart/form-data" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="plan_title">Tiêu đề</label>
        <input id="plan_title" name="title" class="wp-title-input" value="{{ old('title', $item->title) }}" placeholder="Nhập tiêu đề kế hoạch" required autocomplete="off">
      </div>

      <x-wp-metabox title="Tóm tắt">
        <textarea name="summary" class="form-control" rows="3" maxlength="2000" placeholder="Tóm tắt ngắn (hiển thị trên danh sách)">{{ old('summary', $item->summary) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Nội dung" :flush="true">
        <textarea name="content" class="form-control rich-editor rich-editor--cms" rows="14" placeholder="Nội dung chi tiết kế hoạch">{{ old('content', $item->content) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="File đính kèm">
        <div class="form-group mb-0">
          <label>Upload file (PDF, Word…)</label>
          <input type="file" name="file" class="form-control-file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,application/pdf">
          @if($item->file_path)
            <div class="small mt-2">
              Hiện có:
              <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank" rel="noopener">{{ $item->file_path }}</a>
              @if($item->file_size) · {{ $item->file_size }} @endif
            </div>
          @endif
          <small class="form-text text-muted">Admin có thể đính kèm file kế hoạch để người dân tải về.</small>
        </div>
      </x-wp-metabox>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="plan_published" name="published" value="1" @checked(old('published', $item->published ?? true))>
            <label class="custom-control-label" for="plan_published">Hiển thị trên web</label>
          </div>
        </div>
        <div class="form-group">
          <label>Thứ tự</label>
          <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0">
        </div>
        <div class="wp-publish-actions">
          <a href="{{ route('admin.plans.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu kế hoạch</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group"><label>Số hiệu</label><input name="code" class="form-control" value="{{ old('code', $item->code) }}" placeholder="VD: 12/KH-TTHTCĐ"></div>
        <div class="form-group"><label>Loại</label><input name="doc_type" class="form-control" value="{{ old('doc_type', $item->doc_type ?: 'Kế hoạch') }}"></div>
        <div class="form-group"><label>Năm</label><input type="number" name="year" class="form-control" value="{{ old('year', $item->year) }}" min="2000" max="2100"></div>
        <div class="form-group"><label>Ngày ban hành</label><input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', optional($item->issue_date)->format('Y-m-d')) }}"></div>
        <div class="form-group"><label>Cơ quan ban hành</label><input name="issuer" class="form-control" value="{{ old('issuer', $item->issuer) }}"></div>
        <div class="form-group"><label>Người ký</label><input name="signer_name" class="form-control" value="{{ old('signer_name', $item->signer_name) }}"></div>
        <div class="form-group"><label>Chức danh người ký</label><input name="signer_title" class="form-control" value="{{ old('signer_title', $item->signer_title) }}"></div>
        <div class="form-group mb-0"><label>Nơi ban hành</label><input name="place" class="form-control" value="{{ old('place', $item->place) }}"></div>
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
