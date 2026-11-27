@extends('public.layouts.site')
@section('title', $page->title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Trang',
  'title' => $page->title,
  'crumbs' => [['label' => $page->title]],
])
<div class="container-site page-body">
  @if($page->body_type === 'links')
    <div class="grid-2">
      @forelse(($page->links ?: []) as $link)
        @php $href = $link['url'] ?? '#'; @endphp
        <a class="card-soft" style="padding:1.25rem;display:block" href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>
          <h2 style="font-size:1.1rem;color:var(--forest-900)">{{ $link['title'] ?? 'Liên kết' }}</h2>
          @if(!empty($link['blurb']))
            <p class="text-muted mt-2" style="font-size:.875rem">{{ $link['blurb'] }}</p>
          @endif
          <span class="more-link mt-3">Mở liên kết →</span>
        </a>
      @empty
        <p class="empty">Đang cập nhật</p>
      @endforelse
    </div>
  @else
    <article class="card-soft content-prose content-prose--wide" style="padding:1.5rem;max-width:none">
      @safeHtml($page->content)
    </article>
  @endif
</div>
@endsection
