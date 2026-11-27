@extends('public.layouts.site')
@section('title', 'Thư viện số')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Học liệu',
  'title' => 'Thư viện số',
  'description' => 'Ebook từ Thư viện tỉnh Quảng Trị (sachweb) và học liệu của Trung tâm.',
  'crumbs' => [['label' => 'Thư viện số']],
])
@php
  $categories = $categories ?? collect();
  $activeCategory = $activeCategory ?? null;
  $q = $q ?? '';
@endphp
<div class="container-site page-body">
  <form class="hero-search library-toolbar" method="get" action="{{ route('library.public') }}">
    @if($activeCategory)
      <input type="hidden" name="danh-muc" value="{{ $activeCategory->slug }}">
    @endif
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Tìm sách, tác giả…" aria-label="Tìm sách, tác giả">
    <button class="btn btn-primary btn-md" type="submit">Tìm</button>
  </form>

  <div class="library-layout">
    <aside class="library-sidebar" aria-label="Danh mục ebook">
      <h2 class="library-sidebar__title">Danh mục</h2>
      <ul class="library-facets">
        <li>
          <a class="library-facet {{ ! $activeCategory ? 'is-active' : '' }}"
             href="{{ route('library.public', array_filter(['q' => $q ?: null])) }}">
            Tất cả
            <span>{{ number_format($categories->sum('items_count'), 0, ',', '.') }}</span>
          </a>
        </li>
        @foreach($categories as $cat)
          <li>
            <a class="library-facet {{ ($activeCategory?->id === $cat->id) ? 'is-active' : '' }}"
               href="{{ route('library.public', array_filter(['danh-muc' => $cat->slug, 'q' => $q ?: null])) }}">
              {{ $cat->name }}
              <span>{{ number_format((int) $cat->items_count, 0, ',', '.') }}</span>
            </a>
          </li>
        @endforeach
      </ul>
      <p class="library-sidebar__note">Nguồn: <a href="https://sachweb.com/ebookthuvien/thuvientinhquangtri/" target="_blank" rel="noopener">Thư viện tỉnh Quảng Trị</a></p>
    </aside>

    <div>
      @if($activeCategory)
        <p class="library-filter-label">Đang xem: <strong>{{ $activeCategory->name }}</strong></p>
      @endif
      <div class="library-grid">
        @forelse($items as $item)
          <a class="library-card" href="{{ route('library.show', $item) }}">
            <div class="library-card__cover">
              @if($item->coverUrl())
                <img src="{{ $item->coverUrl() }}" alt="" loading="lazy" decoding="async">
              @else
                <span class="library-card__placeholder">Ebook</span>
              @endif
            </div>
            <div class="library-card__body">
              <span class="badge">{{ $item->category?->name ?: \App\Support\AdminLabels::libraryType($item->type) }}</span>
              <div class="course-card__title mt-2">{{ $item->title }}</div>
              <div class="course-card__meta">
                {{ $item->author ?: '—' }}
                @if($item->format) · {{ $item->format }} @endif
              </div>
            </div>
          </a>
        @empty
          <p class="empty">Đang cập nhật</p>
        @endforelse
      </div>
      <div class="pagination-wrap">{{ $items->links() }}</div>
    </div>
  </div>
</div>
@endsection
