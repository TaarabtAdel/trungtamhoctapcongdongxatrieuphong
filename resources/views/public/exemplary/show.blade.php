@extends('public.layouts.site')
@section('title', $item->name)
@php
  $avatar = $item->avatar
    ? (str_starts_with($item->avatar, 'http') ? $item->avatar : asset('storage/'.$item->avatar))
    : asset('storage/placeholders/avatar-400x400.jpg');
@endphp
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => $item->category ?: 'Gương học tập',
  'title' => $item->name,
  'description' => collect([$item->village, $item->headline])->filter()->implode(' · '),
  'crumbs' => [
    ['label' => 'Gương học tập', 'href' => route('exemplary.public')],
    ['label' => \Illuminate\Support\Str::limit($item->name, 40)],
  ],
])
<div class="container-site page-body">
  <article class="card-soft content-prose content-prose--wide" style="padding:1.5rem;max-width:none;margin:0">
    @include('public.partials.entry-meta', [
      'date' => $item->created_at,
      'category' => $item->category,
      'views' => $item->views,
      'extra' => $item->village ? [['icon' => 'tag', 'label' => $setting->localityLabel(), 'value' => $item->village]] : [],
    ])

    <div style="display:flex;gap:1.25rem;align-items:flex-start;flex-wrap:wrap">
      <img src="{{ $avatar }}"
           alt="{{ $item->name }}"
           title="{{ $item->name }}"
           width="144" height="144"
           loading="eager"
           decoding="async"
           style="width:9rem;height:9rem;border-radius:14px;object-fit:cover;background:var(--forest-100);flex-shrink:0">
      <div class="min-w-0" style="flex:1">
        <span class="badge">{{ $item->category }}</span>
        <h2 class="course-card__title mt-2" style="font-size:1.5rem">{{ $item->name }}</h2>
        @if($item->village)
          <div class="course-card__meta">{{ $item->village }}</div>
        @endif
        @if($item->headline)
          <p style="margin-top:.75rem;font-weight:600;color:var(--forest-900);font-size:1.05rem">{{ $item->headline }}</p>
        @endif
      </div>
    </div>

    @if($item->story)
      <div class="content-prose content-prose--wide mt-4">@safeHtml($item->story)</div>
    @endif

    @if(!empty($item->achievements))
      <h3 style="margin-top:1.5rem;font-size:1.05rem;color:var(--forest-900)">Thành tích nổi bật</h3>
      <ul style="margin-top:.75rem;padding-left:1.1rem">
        @foreach($item->achievements as $a)
          <li style="margin-top:.35rem">{{ $a }}</li>
        @endforeach
      </ul>
    @endif

    <div style="margin-top:1.5rem">
      <a class="btn btn-outline btn-md" href="{{ route('exemplary.public') }}">← Danh sách gương học tập</a>
    </div>
  </article>

  @if($related->isNotEmpty())
    <section class="related-block">
      <h3 class="related-block__title">Gương liên quan</h3>
      <div class="related-grid">
        @foreach($related as $r)
          @php
            $rAvatar = $r->avatar
              ? (str_starts_with($r->avatar, 'http') ? $r->avatar : asset('storage/'.$r->avatar))
              : asset('storage/placeholders/avatar-400x400.jpg');
          @endphp
          <a class="related-card" href="{{ route('exemplary.show', $r) }}">
            <img src="{{ $rAvatar }}"
                 alt="{{ $r->name }}"
                 title="{{ $r->name }}"
                 width="72" height="72"
                 loading="lazy"
                 decoding="async">
            <div class="min-w-0">
              <div class="related-card__title">{{ $r->name }}</div>
              <div class="related-card__meta">{{ collect([$r->category, $r->village])->filter()->implode(' · ') }}</div>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
