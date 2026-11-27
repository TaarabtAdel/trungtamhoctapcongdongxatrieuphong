@extends('public.layouts.site')
@section('title', 'Lịch sử địa phương')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Di sản',
  'title' => 'Tìm hiểu lịch sử địa phương',
  'description' => 'Danh mục di tích lịch sử – văn hóa trên địa bàn '.$setting->unitTitle().' (theo Cổng TTĐT huyện/xã Triệu Phong).',
  'crumbs' => [['label' => 'Lịch sử địa phương']],
])
<div class="container-site page-body">
  <div class="grid-3">
    @forelse($sites as $site)
      <a class="card-soft" href="{{ route('heritage.show', $site) }}" style="display:block">
        <div class="course-card__cover paper-grain">
          <img src="{{ $site->coverUrl() }}"
               alt="{{ $site->name }}"
               title="{{ $site->name }}"
               width="600" height="400"
               loading="lazy"
               decoding="async">
        </div>
        <div class="course-card__body">
          <div class="course-card__title">{{ $site->name }}</div>
          <div class="course-card__meta">{{ $site->rank }} · {{ $site->kind }}</div>
          @if($site->location)
            <div class="course-card__meta">{{ $site->location }}</div>
          @endif
          <p class="text-muted mt-2 line-clamp-2" style="font-size:.875rem">{{ $site->summary }}</p>
        </div>
      </a>
    @empty
      <p class="empty">Đang cập nhật</p>
    @endforelse
  </div>
  <div class="pagination-wrap">{{ $sites->links() }}</div>
</div>
@endsection
