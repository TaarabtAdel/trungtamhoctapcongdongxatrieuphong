@extends('public.layouts.site')
@section('title', $plan->title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => $plan->doc_type ?: 'Kế hoạch',
  'title' => $plan->title,
  'crumbs' => [
    ['label' => 'Kế hoạch học tập', 'href' => route('plan')],
    ['label' => \Illuminate\Support\Str::limit($plan->title, 40)],
  ],
])
<div class="container-site page-body">
  <article class="card-soft content-prose content-prose--wide" style="padding:1.5rem;max-width:none;margin:0">
    @include('public.partials.entry-meta', [
      'date' => $plan->issue_date ?? $plan->created_at,
      'dateLabel' => $plan->issue_date ? 'Ngày ban hành' : 'Ngày đăng',
      'author' => $plan->issuer,
      'authorLabel' => 'Cơ quan',
      'category' => $plan->doc_type,
      'extra' => array_filter([
        $plan->code ? ['icon' => 'tag', 'label' => 'Số hiệu', 'value' => $plan->code] : null,
        $plan->year ? ['icon' => 'tag', 'label' => 'Năm', 'value' => (string) $plan->year] : null,
        $plan->place ? ['icon' => 'tag', 'label' => 'Nơi BH', 'value' => $plan->place] : null,
        $plan->signer_name ? ['icon' => 'tag', 'label' => 'Người ký', 'value' => trim($plan->signer_name.($plan->signer_title ? ' — '.$plan->signer_title : ''))] : null,
        $plan->file_size ? ['icon' => 'tag', 'label' => 'Dung lượng', 'value' => $plan->file_size] : null,
      ]),
    ])

    @if($plan->summary)
      <p class="mt-3" style="font-size:1.05rem;color:var(--muted);line-height:1.55">{{ $plan->summary }}</p>
    @endif

    @if($plan->content)
      <div class="content-prose content-prose--wide mt-3">@safeHtml($plan->content)</div>
    @endif

    <div style="margin-top:1.25rem;display:flex;flex-wrap:wrap;gap:.75rem">
      @if($plan->file_path)
        <a class="btn btn-gold btn-md" href="{{ asset('storage/'.$plan->file_path) }}" target="_blank" rel="noopener">Tải / xem file đính kèm</a>
      @endif
      <a class="btn btn-outline btn-md" href="{{ route('plan') }}">← Danh sách kế hoạch</a>
    </div>
  </article>

  @if($related->isNotEmpty())
    <section class="related-block">
      <h3 class="related-block__title">Kế hoạch liên quan</h3>
      <div class="related-grid">
        @foreach($related as $p)
          <a class="related-card" href="{{ route('plan.show', $p) }}">
            <div class="min-w-0">
              <div class="related-card__title">{{ $p->title }}</div>
              <div class="related-card__meta">{{ collect([$p->code, $p->year ? 'Năm '.$p->year : null, $p->doc_type])->filter()->implode(' · ') }}</div>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
