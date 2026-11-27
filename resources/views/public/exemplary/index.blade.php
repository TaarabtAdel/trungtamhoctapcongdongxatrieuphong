@extends('public.layouts.site')
@section('title', 'Gương học tập')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Người tốt, việc tốt',
  'title' => 'Gương học tập tiêu biểu',
  'description' => 'Những tấm gương học tập và đóng góp cho cộng đồng.',
  'crumbs' => [['label' => 'Gương học tập']],
])
<div class="container-site page-body">
  <div class="grid-2">
    @forelse($items as $item)
      @php
        $avatar = $item->avatar
          ? (str_starts_with($item->avatar, 'http') ? $item->avatar : asset('storage/'.$item->avatar))
          : asset('storage/placeholders/avatar-400x400.jpg');
      @endphp
      <a class="card-soft" style="padding:1.5rem;display:flex;gap:1rem;text-decoration:none;color:inherit" href="{{ route('exemplary.show', $item) }}">
        <img src="{{ $avatar }}"
             alt="{{ $item->name }}"
             title="{{ $item->name }}"
             width="88" height="88"
             loading="lazy"
             decoding="async"
             style="width:5.5rem;height:5.5rem;border-radius:12px;object-fit:cover;flex-shrink:0;background:var(--forest-100)">
        <div class="min-w-0">
          <span class="badge">{{ $item->category }}</span>
          <h2 class="course-card__title mt-2">{{ $item->name }}</h2>
          <div class="course-card__meta">{{ $item->village }}</div>
          <p style="margin-top:.75rem;font-weight:600;color:var(--forest-900)">{{ $item->headline }}</p>
          @if($item->story)
            <p class="text-muted mt-2 line-clamp-4" style="font-size:.875rem">{{ strip_tags($item->story) }}</p>
          @endif
          <span class="more-link mt-2">Xem chi tiết →</span>
        </div>
      </a>
    @empty
      <p class="empty">Đang cập nhật</p>
    @endforelse
  </div>
  <div class="pagination-wrap">{{ $items->links() }}</div>
</div>
@endsection
