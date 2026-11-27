@extends('public.layouts.site')
@section('title', 'Kế hoạch học tập')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Chuyên mục 04',
  'title' => 'Kế hoạch học tập',
  'description' => 'Kế hoạch năm, chương trình và các văn bản định hướng hoạt động của Trung tâm.',
  'crumbs' => [['label' => 'Kế hoạch học tập']],
])
<div class="container-site page-body">
  @php $planIntro = \App\Models\Page::htmlOf('plan_intro') ?: $setting->plan_html; @endphp
  @if($planIntro)
    <div class="card-soft content-prose content-prose--wide mb-4" style="padding:1.25rem 1.5rem;max-width:none">
      @safeHtml($planIntro)
    </div>
  @endif

  <ul class="doc-list">
    @forelse($plans as $p)
      <li>
        <a href="{{ route('plan.show', $p) }}">
          <svg class="icon-inline" style="color:var(--clay-500);margin-top:.15rem;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          <div style="flex:1;min-width:0">
            <div class="doc-list__title">{{ $p->title }}</div>
            <div class="doc-list__meta">
              {{ collect([
                $p->code,
                $p->year ? 'Năm '.$p->year : null,
                $p->doc_type,
                optional($p->issue_date)->format('d/m/Y'),
                $p->issuer,
              ])->filter()->implode(' · ') }}
            </div>
            @if($p->summary)
              <p class="text-muted mt-1 mb-0 line-clamp-2" style="font-size:.8125rem">{{ \Illuminate\Support\Str::limit(strip_tags($p->summary), 140) }}</p>
            @endif
          </div>
        </a>
      </li>
    @empty
      <li style="padding:1rem" class="text-muted">Đang cập nhật</li>
    @endforelse
  </ul>
  @if($plans->hasPages())
    <div class="pagination-wrap">{{ $plans->links() }}</div>
  @endif
</div>
@endsection
