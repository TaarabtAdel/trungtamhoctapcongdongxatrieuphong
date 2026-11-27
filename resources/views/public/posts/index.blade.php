@extends('public.layouts.site')
@php
  $kind = $kind ?? 'tin-tuc';
  $isNotice = $kind === 'thong-bao';
  $title = $title ?? ($isNotice ? 'Thông báo' : 'Tin tức – hoạt động');
  $description = $description ?? '';
  $routeName = $routeName ?? ($isNotice ? 'notices.index' : 'posts.index');
  $categories = $categories ?? collect();
  $activeCategory = $activeCategory ?? null;
@endphp
@section('title', $title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => $isNotice ? 'Thông báo' : 'Tin tức',
  'title' => $title,
  'description' => $description,
  'crumbs' => [
    ['label' => $isNotice ? 'Thông báo' : 'Tin tức'],
  ],
])
<div class="container-site page-body">
  <div class="flex-pills mb-3">
    <a class="pill" href="{{ route('posts.index') }}" @if(! $isNotice) style="border-color:var(--forest-500);color:var(--forest-700)" @endif>Tin tức</a>
    <a class="pill" href="{{ route('notices.index') }}" @if($isNotice) style="border-color:var(--forest-500);color:var(--forest-700)" @endif>Thông báo</a>
  </div>
  @if($categories->isNotEmpty())
    <div class="flex-pills mb-4">
      <a class="pill" href="{{ route($routeName) }}" @if(! $activeCategory) style="border-color:var(--forest-500);color:var(--forest-700)" @endif>Tất cả danh mục</a>
      @foreach($categories as $cat)
        <a class="pill"
           href="{{ route($routeName, ['danh-muc' => $cat->slug]) }}"
           @if($activeCategory && $activeCategory->id === $cat->id) style="border-color:var(--forest-500);color:var(--forest-700)" @endif>{{ $cat->name }}</a>
      @endforeach
    </div>
  @endif
  <div class="grid-2">
    @forelse($posts as $post)
      <div class="card-soft" style="padding:1.25rem">
        @include('public.partials.post-card', ['post' => $post])
        @if($post->summary)
          <p class="text-muted mt-3 line-clamp-2" style="font-size:.875rem">{{ $post->summary }}</p>
        @endif
      </div>
    @empty
      <p class="empty">Đang cập nhật</p>
    @endforelse
  </div>
  <div class="pagination-wrap">{{ $posts->links() }}</div>
</div>
@endsection
