@extends('public.layouts.site')
@section('title', $item->title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Thư viện số',
  'title' => $item->title,
  'crumbs' => [
    ['label' => 'Thư viện số', 'href' => route('library.public')],
    ['label' => \Illuminate\Support\Str::limit($item->title, 40)],
  ],
])
<div class="container-site page-body">
  <article class="card-soft content-prose content-prose--wide" style="padding:1.5rem;max-width:none;margin:0">
    <div class="library-detail">
      @if($item->coverUrl())
        <div class="library-detail__cover">
          <img src="{{ $item->coverUrl() }}" alt="" loading="lazy" decoding="async">
        </div>
      @endif
      <div class="library-detail__main">
        @include('public.partials.entry-meta', [
          'date' => $item->created_at,
          'author' => $item->author,
          'category' => $item->category?->name ?: \App\Support\AdminLabels::libraryType($item->type),
          'views' => $item->views,
          'extra' => $item->format ? [['icon' => 'tag', 'label' => 'Định dạng', 'value' => $item->format]] : [],
        ])
        <span class="badge">{{ $item->category?->name ?: \App\Support\AdminLabels::libraryType($item->type) }}</span>
        @if($item->description)
          <div class="content-prose content-prose--wide mt-3">@safeHtml($item->description)</div>
        @else
          <p class="text-muted mt-3">Đang cập nhật</p>
        @endif
        <div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;gap:.75rem">
          @if($item->file_path)
            <a class="btn btn-gold btn-md" href="{{ asset('storage/'.$item->file_path) }}" target="_blank" rel="noopener">Tải / xem file đính kèm</a>
          @elseif($item->external_url)
            <a class="btn btn-gold btn-md" href="{{ $item->external_url }}" target="_blank" rel="noopener">Xem online</a>
          @endif
          @if($item->external_url && $item->file_path)
            <a class="btn btn-outline btn-md" href="{{ $item->external_url }}" target="_blank" rel="noopener">Nguồn ngoài</a>
          @endif
          @if($item->course)
            <a class="btn btn-outline btn-md" href="{{ route('courses.show', $item->course) }}">Khóa liên quan</a>
          @endif
          <a class="btn btn-outline btn-md" href="{{ route('library.public', array_filter(['danh-muc' => $item->category?->slug])) }}">← Thư viện số</a>
        </div>
      </div>
    </div>
  </article>

  @if($related->isNotEmpty())
    <section class="related-block">
      <h3 class="related-block__title">Học liệu liên quan</h3>
      <div class="related-grid">
        @foreach($related as $r)
          <a class="related-card" href="{{ route('library.show', $r) }}">
            <div class="min-w-0">
              <div class="related-card__title">{{ $r->title }}</div>
              <div class="related-card__meta">{{ collect([$r->type, $r->format])->filter()->implode(' · ') }}</div>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
