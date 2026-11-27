@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa gương học tập' : 'Thêm gương học tập')
@section('page_title', $item->exists ? 'Sửa gương học tập' : 'Thêm gương học tập')
@section('page_subtitle', '')
@section('page_actions')
  <a href="{{ route('admin.exemplary.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  @if($item->exists && $item->slug)
    <a href="{{ route('exemplary.show', $item) }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
  @endif
@endsection

@section('content')
<form method="post" action="{{ $item->exists ? route('admin.exemplary.update', $item) : route('admin.exemplary.store') }}" enctype="multipart/form-data" class="wp-edit">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="ex_name">Tên</label>
        <input id="ex_name" name="name" class="wp-title-input" value="{{ old('name', $item->name) }}" placeholder="Họ tên / tên gương" required autocomplete="off">
      </div>

      @if($item->exists && $item->slug)
        <div class="wp-permalink">
          <strong>Đường dẫn cố định:</strong>
          <span class="wp-permalink__base">{{ url('/guong-hoc-tap') }}/</span>
          <span class="wp-permalink__slug" style="border:0;background:transparent;padding:0">{{ $item->slug }}</span>
          <a class="wp-permalink__view" href="{{ route('exemplary.show', $item) }}" target="_blank" rel="noopener">Xem</a>
        </div>
      @endif

      <div class="form-group mb-0">
        <input name="headline" class="form-control" value="{{ old('headline', $item->headline) }}" placeholder="Tiêu đề ngắn / khẩu hiệu">
      </div>

      <x-wp-metabox title="Câu chuyện" :flush="true">
        <textarea name="story" class="form-control rich-editor rich-editor--cms" rows="16">{{ old('story', $item->story) }}</textarea>
      </x-wp-metabox>

      <x-wp-metabox title="Thành tựu">
        <textarea name="achievements" class="form-control" rows="5" placeholder="Mỗi dòng một ý">{{ old('achievements', is_array($item->achievements)?implode("\n",$item->achievements):'') }}</textarea>
        <small class="form-text text-muted mb-0">Mỗi dòng một thành tích.</small>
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
          <a href="{{ route('admin.exemplary.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu gương</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group"><label>Danh hiệu *</label><input name="category" class="form-control" value="{{ old('category', $item->category) }}" required></div>
        <div class="form-group mb-0"><label>{{ $setting->localityLabel() }}</label><input name="village" class="form-control" value="{{ old('village', $item->village) }}"></div>
      </x-wp-metabox>

      <x-wp-metabox title="Ảnh đại diện">
        @include('admin.partials.image-crop-field', [
          'name' => 'avatar_file',
          'label' => 'Upload ảnh',
          'aspect' => '1/1',
          'width' => 400,
          'height' => 400,
          'preview' => \App\Support\MediaUpload::url($item->avatar),
        ])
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
