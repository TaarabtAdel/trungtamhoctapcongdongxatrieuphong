@extends('public.layouts.site')
@section('title', 'Hình ảnh – video')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Chuyên mục 11',
  'title' => 'Thư viện hình ảnh – video',
  'description' => 'Hình ảnh lớp học, hội nghị, sự kiện và video bài giảng, phóng sự của Trung tâm.',
  'crumbs' => [['label' => 'Hình ảnh – video']],
])
<div class="container-site page-body">
  <div class="flex-pills" role="tablist" aria-label="Lọc album">
    <a class="pill {{ $album === '' ? 'is-active' : '' }}" href="{{ route('gallery.public', array_filter(['loai' => $type ?: null])) }}">Tất cả</a>
    @foreach($albums as $a)
      <a class="pill {{ $album === $a ? 'is-active' : '' }}" href="{{ route('gallery.public', array_filter(['album' => $a, 'loai' => $type ?: null])) }}">{{ $a }}</a>
    @endforeach
  </div>
  <div class="flex-pills flex-pills--sm" style="margin-top:-0.75rem">
    <a class="pill {{ $type === '' ? 'is-active' : '' }}" href="{{ route('gallery.public', array_filter(['album' => $album ?: null])) }}">Ảnh + video</a>
    <a class="pill {{ $type === 'image' ? 'is-active' : '' }}" href="{{ route('gallery.public', array_filter(['album' => $album ?: null, 'loai' => 'image'])) }}">Chỉ ảnh</a>
    <a class="pill {{ $type === 'video' ? 'is-active' : '' }}" href="{{ route('gallery.public', array_filter(['album' => $album ?: null, 'loai' => 'video'])) }}">Chỉ video</a>
  </div>

  <div class="gallery-masonry">
    @forelse($items as $i => $item)
      @php
        $isVideo = $item->type === 'video';
        $photosPayload = $item->photos->map(fn ($p) => [
          'src' => $p->mediaUrl(),
          'caption' => $p->caption ?: $item->title,
        ])->filter(fn ($p) => filled($p['src']))->values();
        $src = $item->coverUrl() ?: asset('images/hero.jpg');
        $openUrl = $item->playUrl() ?: $src;
        $count = $photosPayload->count();
      @endphp
      <button
        type="button"
        class="gallery-card"
        data-gallery-open
        data-title="{{ $item->title }}"
        data-src="{{ $src }}"
        data-type="{{ $item->type }}"
        data-play="{{ $openUrl }}"
        data-album="{{ $item->album }}"
        data-date="{{ optional($item->item_date)->format('d/m/Y') }}"
        data-duration="{{ $item->duration }}"
        data-summary="{{ $item->summary }}"
        data-photos='@json($photosPayload)'
      >
        <img src="{{ $src }}"
             alt="{{ $item->title }}"
             title="{{ $item->title }}"
             width="480" height="360"
             loading="lazy"
             decoding="async">
        <div class="gallery-card__shade"></div>
        @if($isVideo)
          <span class="gallery-card__badge">
            <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            {{ $item->duration ?: 'Video' }}
          </span>
        @elseif($count > 1)
          <span class="gallery-card__badge gallery-card__badge--count">{{ $count }} ảnh</span>
        @endif
        <div class="gallery-card__meta">
          <div class="gallery-card__album">
            {{ $item->album ?: ($isVideo ? 'Video' : 'Album ảnh') }}
            @if($item->item_date) · {{ $item->item_date->format('d/m/Y') }}@endif
          </div>
          <div class="gallery-card__title">{{ $item->title }}</div>
          @if($item->summary)
            <div class="gallery-card__caption">{{ \Illuminate\Support\Str::limit($item->summary, 90) }}</div>
          @endif
        </div>
      </button>
    @empty
      <p class="empty">Đang cập nhật</p>
    @endforelse
  </div>

  @if($items->hasPages())
    <div class="pagination-wrap">{{ $items->links() }}</div>
  @endif
</div>

<div class="gallery-lightbox" id="galleryLightbox" hidden>
  <div class="gallery-lightbox__backdrop" data-gallery-close></div>
  <div class="gallery-lightbox__dialog" role="dialog" aria-modal="true" aria-labelledby="galleryLightboxTitle">
    <button type="button" class="gallery-lightbox__close" data-gallery-close aria-label="Đóng">×</button>
    <div class="gallery-lightbox__head">
      <h2 id="galleryLightboxTitle" class="gallery-lightbox__title"></h2>
      <p class="gallery-lightbox__sub" id="galleryLightboxSub"></p>
    </div>
    <div class="gallery-lightbox__stage" id="galleryLightboxStage"></div>
    <p class="gallery-lightbox__caption" id="galleryLightboxCaption"></p>
    <div class="gallery-lightbox__nav" id="galleryLightboxNav" hidden>
      <button type="button" class="gallery-lightbox__nav-btn" id="galleryLightboxPrev" aria-label="Ảnh trước">‹</button>
      <span class="gallery-lightbox__counter" id="galleryLightboxCounter"></span>
      <button type="button" class="gallery-lightbox__nav-btn" id="galleryLightboxNext" aria-label="Ảnh sau">›</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var box = document.getElementById('galleryLightbox');
  if (!box) return;
  var titleEl = document.getElementById('galleryLightboxTitle');
  var subEl = document.getElementById('galleryLightboxSub');
  var stage = document.getElementById('galleryLightboxStage');
  var captionEl = document.getElementById('galleryLightboxCaption');
  var nav = document.getElementById('galleryLightboxNav');
  var counter = document.getElementById('galleryLightboxCounter');
  var photos = [];
  var index = 0;

  function close() {
    box.hidden = true;
    document.body.style.overflow = '';
    stage.innerHTML = '';
    captionEl.textContent = '';
    nav.hidden = true;
    photos = [];
    index = 0;
  }

  function isEmbed(url) {
    return /youtube\.com|youtu\.be|vimeo\.com/i.test(url || '');
  }

  function embedUrl(url) {
    var m = (url || '').match(/(?:youtu\.be\/|v=|embed\/)([A-Za-z0-9_-]{6,})/);
    if (m) return 'https://www.youtube.com/embed/' + m[1] + '?autoplay=1';
    m = (url || '').match(/vimeo\.com\/(\d+)/);
    if (m) return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1';
    return url;
  }

  function renderPhoto() {
    if (!photos.length) return;
    var p = photos[index] || photos[0];
    stage.innerHTML = '';
    var img = document.createElement('img');
    img.src = p.src;
    img.alt = p.caption || '';
    stage.appendChild(img);
    captionEl.textContent = p.caption || '';
    counter.textContent = (index + 1) + ' / ' + photos.length;
  }

  function open(btn) {
    var title = btn.getAttribute('data-title') || '';
    var src = btn.getAttribute('data-src') || '';
    var type = btn.getAttribute('data-type') || 'image';
    var play = btn.getAttribute('data-play') || src;
    var album = btn.getAttribute('data-album') || '';
    var date = btn.getAttribute('data-date') || '';
    var duration = btn.getAttribute('data-duration') || '';
    var summary = btn.getAttribute('data-summary') || '';
    titleEl.textContent = title;
    subEl.textContent = [album, date, duration, summary].filter(Boolean).join(' · ');
    stage.innerHTML = '';
    captionEl.textContent = '';
    photos = [];
    index = 0;
    nav.hidden = true;

    if (type === 'video' && isEmbed(play)) {
      var iframe = document.createElement('iframe');
      iframe.src = embedUrl(play);
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      iframe.title = title;
      stage.appendChild(iframe);
    } else if (type === 'video' && /\.(mp4|webm|ogg)(\?|$)/i.test(play)) {
      var video = document.createElement('video');
      video.src = play;
      video.controls = true;
      video.autoplay = true;
      video.playsInline = true;
      stage.appendChild(video);
    } else if (type === 'video') {
      var poster = document.createElement('img');
      poster.src = src;
      poster.alt = title;
      stage.appendChild(poster);
      var overlay = document.createElement('a');
      overlay.className = 'gallery-lightbox__play';
      overlay.href = play;
      overlay.target = '_blank';
      overlay.rel = 'noopener';
      overlay.innerHTML = '<span>▶</span> Mở video';
      stage.appendChild(overlay);
    } else {
      try {
        photos = JSON.parse(btn.getAttribute('data-photos') || '[]') || [];
      } catch (e) {
        photos = [];
      }
      if (!photos.length && src) {
        photos = [{ src: src, caption: summary || title }];
      }
      if (photos.length > 1) nav.hidden = false;
      renderPhoto();
    }

    box.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  document.getElementById('galleryLightboxPrev').addEventListener('click', function () {
    if (!photos.length) return;
    index = (index - 1 + photos.length) % photos.length;
    renderPhoto();
  });
  document.getElementById('galleryLightboxNext').addEventListener('click', function () {
    if (!photos.length) return;
    index = (index + 1) % photos.length;
    renderPhoto();
  });

  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-gallery-open]');
    if (openBtn) {
      e.preventDefault();
      open(openBtn);
      return;
    }
    if (e.target.closest('[data-gallery-close]')) close();
  });
  document.addEventListener('keydown', function (e) {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft' && photos.length > 1) {
      index = (index - 1 + photos.length) % photos.length;
      renderPhoto();
    }
    if (e.key === 'ArrowRight' && photos.length > 1) {
      index = (index + 1) % photos.length;
      renderPhoto();
    }
  });
})();
</script>
@endpush
