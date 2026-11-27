@extends('public.layouts.site')
@section('title', $site->name)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Di tích',
  'title' => $site->name,
  'crumbs' => [
    ['label' => 'Lịch sử địa phương', 'href' => route('heritage.index')],
    ['label' => \Illuminate\Support\Str::limit($site->name, 40)],
  ],
])
<div class="container-site page-body">
  <article class="content-prose content-prose--wide" style="margin:0;max-width:none">
    <figure style="margin:0 0 1.5rem">
      <img src="{{ $site->coverUrl() }}"
           alt="{{ $site->name }}"
           title="{{ $site->name }}"
           width="1200" height="800"
           style="width:100%;height:auto;border-radius:8px;display:block"
           loading="eager"
           decoding="async">
    </figure>
    @include('public.partials.entry-meta', [
      'date' => $site->created_at,
      'category' => $site->kind,
      'views' => $site->views,
      'extra' => array_filter([
        $site->rank ? ['icon' => 'tag', 'label' => 'Xếp hạng', 'value' => $site->rank] : null,
        $site->location ? ['icon' => 'tag', 'label' => 'Địa điểm', 'value' => $site->location] : null,
        $site->decision ? ['icon' => 'tag', 'label' => 'Quyết định', 'value' => $site->decision] : null,
        $site->managed_by ? ['icon' => 'tag', 'label' => 'Quản lý', 'value' => $site->managed_by] : null,
      ]),
    ])
    @if($site->summary)
      <p style="font-size:1.125rem;color:var(--muted);margin-bottom:1.5rem">{{ $site->summary }}</p>
    @endif
    @foreach ($site->article ?? [] as $para)
      <div class="mb-4">@safeHtml($para)</div>
    @endforeach
    @if ($site->visit_tips)
      <h2 style="font-size:1.25rem;color:var(--forest-900);margin:1.5rem 0 .75rem">Gợi ý tìm hiểu</h2>
      <ul style="padding-left:1.25rem;list-style:disc" class="space-y-2">
        @foreach($site->visit_tips as $t)<li>{{ $t }}</li>@endforeach
      </ul>
    @endif
  </article>
</div>
@endsection
