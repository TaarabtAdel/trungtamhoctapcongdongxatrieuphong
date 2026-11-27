@php
  $name = $name ?? 'image_file';
  $label = $label ?? 'Upload ảnh';
  $aspect = $aspect ?? '16/9';
  $outWidth = (int) ($width ?? 800);
  $outHeight = (int) ($height ?? 450);
  $hint = $hint ?? ("Khuyến nghị {$outWidth}×{$outHeight} — chọn ảnh sẽ mở khung cắt");
  $preview = $preview ?? null;
  $accept = $accept ?? 'image/*';
  $id = $id ?? ('crop_'.preg_replace('/[^a-z0-9_]+/i', '_', $name));
@endphp
<div class="image-crop-field" data-image-crop
     data-aspect="{{ $aspect }}"
     data-width="{{ $outWidth }}"
     data-height="{{ $outHeight }}">
  <label class="d-block">{{ $label }}</label>
  <input type="file"
         id="{{ $id }}"
         name="{{ $name }}"
         class="form-control-file image-crop-field__input"
         accept="{{ $accept }}">
  <small class="form-text text-muted">{{ $hint }}</small>
  <div class="image-crop-field__preview-wrap mt-2 {{ $preview ? '' : 'd-none' }}">
    <img src="{{ $preview }}" alt="" class="cover-preview image-crop-field__preview">
    <div class="small text-muted mt-1 image-crop-field__meta">
      @if($preview) Ảnh hiện tại · mục tiêu {{ $outWidth }}×{{ $outHeight }} @endif
    </div>
  </div>
</div>
