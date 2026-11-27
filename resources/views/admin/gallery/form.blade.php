@extends('admin.layouts.app')
@section('title', $item->exists ? 'Sửa album / media' : 'Thêm album / media')
@section('page_title', $item->exists ? 'Sửa album / media' : 'Thêm album / media')
@section('page_subtitle', $item->type === 'video' ? 'Video đơn' : 'Album ảnh — nhiều ảnh, mỗi ảnh có mô tả ngắn')
@section('page_actions')
  <a href="{{ route('admin.gallery.index') }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
  <a href="{{ route('gallery.public') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem thư viện ↗</a>
@endsection

@section('content')
@php
  $isVideo = old('type', $item->type) === 'video';
  $photos = $item->relationLoaded('photos') ? $item->photos : collect();
@endphp
<form method="post" action="{{ $item->exists ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" enctype="multipart/form-data" class="wp-edit" id="galleryForm">
  @csrf @if($item->exists) @method('PUT') @endif

  <div class="wp-edit__layout">
    <div class="wp-edit__main">
      <div class="wp-title-wrap">
        <label class="sr-only" for="gallery_title">Tiêu đề</label>
        <input id="gallery_title" name="title" class="wp-title-input" value="{{ old('title', $item->title) }}" placeholder="{{ $isVideo ? 'Tiêu đề video' : 'Tên album ảnh' }}" required autocomplete="off">
      </div>

      <x-wp-metabox title="Mô tả ngắn album">
        <textarea name="summary" class="form-control" rows="2" maxlength="500" placeholder="Mô tả ngắn về album / media (tối đa 500 ký tự)">{{ old('summary', $item->summary) }}</textarea>
      </x-wp-metabox>

      <div id="galleryAlbumBlock" style="{{ $isVideo ? 'display:none' : '' }}">
        <x-wp-metabox title="Ảnh trong album">
          <p class="text-muted small mb-3">Thêm nhiều ảnh; mỗi ảnh có mô tả ngắn hiển thị trên web. Có thể sắp thứ tự và xóa ảnh cũ.</p>

          <div class="gallery-photo-list" id="galleryPhotoList">
            @forelse($photos as $photo)
              <div class="gallery-photo-row" data-photo-id="{{ $photo->id }}">
                <div class="gallery-photo-row__thumb">
                  <img src="{{ $photo->mediaUrl() }}" alt="">
                </div>
                <div class="gallery-photo-row__body">
                  <label class="small text-muted mb-1 d-block">Mô tả ngắn</label>
                  <input type="text" name="photos[{{ $photo->id }}][caption]" class="form-control form-control-sm" value="{{ old('photos.'.$photo->id.'.caption', $photo->caption) }}" maxlength="500" placeholder="VD: Học viên thực hành cài VNeID">
                  <div class="d-flex align-items-center mt-2">
                    <label class="small text-muted mb-0 mr-2">Thứ tự</label>
                    <input type="number" name="photos[{{ $photo->id }}][sort_order]" class="form-control form-control-sm" style="width:5rem" value="{{ old('photos.'.$photo->id.'.sort_order', $photo->sort_order) }}" min="0">
                    <label class="ml-auto mb-0 small text-danger">
                      <input type="checkbox" name="photos_delete[]" value="{{ $photo->id }}"> Xóa ảnh
                    </label>
                  </div>
                </div>
              </div>
            @empty
              <p class="text-muted small mb-3" id="galleryPhotoEmpty">Chưa có ảnh — chọn file bên dưới.</p>
            @endforelse
          </div>

          <hr>
          <div class="form-group mb-2">
            <label for="new_photos">Thêm ảnh mới (có thể chọn nhiều)</label>
            <input type="file" name="new_photos[]" id="new_photos" class="form-control-file" accept="image/*" multiple>
            <small class="form-text text-muted">JPG/PNG/WebP, tối đa ~20MB mỗi ảnh. Sau khi chọn sẽ hiện ô mô tả cho từng ảnh.</small>
          </div>
          <div id="galleryNewCaptions" class="gallery-new-captions"></div>
        </x-wp-metabox>
      </div>

      <div id="galleryVideoBlock" style="{{ $isVideo ? '' : 'display:none' }}">
        <x-wp-metabox title="Video">
          @include('admin.partials.image-crop-field', [
            'name' => 'media',
            'label' => 'Upload video / ảnh poster',
            'aspect' => '16/9',
            'width' => 1280,
            'height' => 720,
            'accept' => 'image/*,video/mp4,video/webm',
            'hint' => 'Poster ảnh có khung cắt 16:9. Video MP4/WebM bỏ qua cắt.',
            'preview' => $item->mediaUrl(),
          ])
          @if($item->exists && $item->isVideoFile())
            <div class="mt-2">
              <video src="{{ $item->mediaUrl() }}" controls style="max-width:100%;max-height:240px;background:#000"></video>
            </div>
          @endif
          <div class="form-group mt-3 mb-0">
            <label>URL ngoài (YouTube / Vimeo)</label>
            <input name="external_url" class="form-control" value="{{ old('external_url', $item->external_url) }}" placeholder="https://…">
          </div>
        </x-wp-metabox>
      </div>
    </div>

    <aside class="wp-edit__side">
      <x-wp-metabox title="Xuất bản" :publish="true">
        <div class="form-group">
          <label>Ngày</label>
          <input type="date" name="item_date" class="form-control" value="{{ old('item_date', optional($item->item_date)->format('Y-m-d') ?: now()->format('Y-m-d')) }}">
        </div>
        <div class="wp-publish-actions">
          <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
          <button class="btn btn-primary btn-sm" type="submit">Lưu</button>
        </div>
      </x-wp-metabox>

      <x-wp-metabox title="Phân loại">
        <div class="form-group">
          <label>Nhóm album</label>
          <input name="album" class="form-control" list="gallery-albums" value="{{ old('album', $item->album) }}" placeholder="VD: Lớp học, Sự kiện…">
          <datalist id="gallery-albums">
            @foreach(['Lớp học','Sự kiện','Thư viện','Video bài giảng','Phóng sự','Demo size'] as $a)
              <option value="{{ $a }}"></option>
            @endforeach
          </datalist>
        </div>
        <div class="form-group">
          <label>Loại</label>
          <select name="type" id="gallery_type" class="form-control select2">
            <option value="image" @selected(old('type',$item->type)=='image')>Album ảnh</option>
            <option value="video" @selected(old('type',$item->type)=='video')>Video</option>
          </select>
        </div>
        <div class="form-group mb-0" id="galleryDurationWrap" style="{{ $isVideo ? '' : 'display:none' }}">
          <label>Thời lượng (video)</label>
          <input name="duration" class="form-control" value="{{ old('duration', $item->duration) }}" placeholder="10:24">
        </div>
      </x-wp-metabox>
    </aside>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
  var typeSelect = document.getElementById('gallery_type');
  var albumBlock = document.getElementById('galleryAlbumBlock');
  var videoBlock = document.getElementById('galleryVideoBlock');
  var durationWrap = document.getElementById('galleryDurationWrap');
  var fileInput = document.getElementById('new_photos');
  var captionsBox = document.getElementById('galleryNewCaptions');

  function toggleType() {
    var isVideo = (typeSelect.value || 'image') === 'video';
    if (albumBlock) albumBlock.style.display = isVideo ? 'none' : '';
    if (videoBlock) videoBlock.style.display = isVideo ? '' : 'none';
    if (durationWrap) durationWrap.style.display = isVideo ? '' : 'none';
  }

  if (typeSelect) {
    $(typeSelect).on('change', toggleType);
    typeSelect.addEventListener('change', toggleType);
  }

  if (fileInput && captionsBox) {
    fileInput.addEventListener('change', function () {
      captionsBox.innerHTML = '';
      var files = Array.prototype.slice.call(fileInput.files || []);
      files.forEach(function (file, i) {
        var row = document.createElement('div');
        row.className = 'gallery-new-caption-row';
        var label = document.createElement('label');
        label.className = 'small text-muted mb-1 d-block';
        label.textContent = 'Mô tả — ' + (file.name || ('Ảnh ' + (i + 1)));
        var input = document.createElement('input');
        input.type = 'text';
        input.name = 'new_captions[' + i + ']';
        input.className = 'form-control form-control-sm';
        input.maxLength = 500;
        input.placeholder = 'Mô tả ngắn cho ảnh này';
        row.appendChild(label);
        row.appendChild(input);
        captionsBox.appendChild(row);
      });
    });
  }
})();
</script>
@endpush
