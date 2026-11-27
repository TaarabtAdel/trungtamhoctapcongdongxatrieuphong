@extends('public.layouts.site')
@section('title', $post->title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => $post->isNotice() ? 'Thông báo' : 'Tin tức',
  'title' => $post->title,
  'crumbs' => [
    ['label' => $post->isNotice() ? 'Thông báo' : 'Tin tức', 'href' => $post->publicIndexUrl()],
    ['label' => \Illuminate\Support\Str::limit($post->title, 40)],
  ],
])
<div class="container-site page-body">
  <article class="content-prose content-prose--wide" style="margin:0;max-width:none">
    @include('public.partials.entry-meta', [
      'date' => $post->published_date ?? $post->created_at,
      'author' => $post->author,
      'category' => $post->categoryLabel(),
      'views' => $post->views,
    ])
    @if($post->summary)
      <p style="font-size:1.125rem;color:var(--muted);margin-bottom:1.5rem">{{ $post->summary }}</p>
    @endif
    @if($post->image)
      @php $img = str_starts_with($post->image, 'http') ? $post->image : asset('storage/'.$post->image); @endphp
      <img src="{{ $img }}"
           alt="{{ $post->title }}"
           title="{{ $post->title }}"
           width="1200" height="800"
           loading="eager"
           decoding="async"
           style="width:100%;height:auto;border-radius:var(--radius-lg);margin-bottom:1.5rem">
    @endif
    <div class="content-prose content-prose--wide">@safeHtml($post->content)</div>
  </article>
</div>
@endsection
