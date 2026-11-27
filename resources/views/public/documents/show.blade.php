@extends('public.layouts.site')
@section('title', $document->title)
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => $document->doc_type ?: 'Văn bản',
  'title' => $document->title,
  'crumbs' => [
    ['label' => 'Văn bản', 'href' => route('documents.public')],
    ['label' => \Illuminate\Support\Str::limit($document->title, 40)],
  ],
])
<div class="container-site page-body">
  <article class="card-soft content-prose content-prose--wide" style="padding:1.5rem;max-width:none;margin:0">
    @include('public.partials.entry-meta', [
      'date' => $document->issue_date ?? $document->created_at,
      'dateLabel' => $document->issue_date ? 'Ngày ban hành' : 'Ngày đăng',
      'author' => $document->issuer,
      'authorLabel' => 'Cơ quan',
      'category' => $document->doc_type,
      'views' => $document->views,
      'extra' => array_filter([
        $document->code ? ['icon' => 'tag', 'label' => 'Số hiệu', 'value' => $document->code] : null,
        $document->level ? ['icon' => 'tag', 'label' => 'Cấp', 'value' => $document->level] : null,
        $document->file_size ? ['icon' => 'tag', 'label' => 'Dung lượng', 'value' => $document->file_size] : null,
      ]),
    ])
    @if($document->summary)
      <div class="content-prose content-prose--wide mt-3">@safeHtml($document->summary)</div>
    @endif
    <div style="margin-top:1rem;display:flex;flex-wrap:wrap;gap:.75rem">
      @if($document->file_path)
        <a class="btn btn-gold btn-md" href="{{ asset('storage/'.$document->file_path) }}" target="_blank" rel="noopener">Tải / xem file</a>
      @elseif($document->external_url)
        <a class="btn btn-gold btn-md" href="{{ $document->external_url }}" target="_blank" rel="noopener">Tải từ nguồn gốc</a>
      @endif
      @if($document->external_url && $document->file_path)
        <a class="btn btn-outline btn-md" href="{{ $document->external_url }}" target="_blank" rel="noopener">Nguồn gốc</a>
      @endif
      <a class="btn btn-outline btn-md" href="{{ route('documents.public') }}">← Danh sách văn bản</a>
    </div>
  </article>

  @if($related->isNotEmpty())
    <section class="related-block">
      <h3 class="related-block__title">Văn bản liên quan</h3>
      <div class="related-grid">
        @foreach($related as $d)
          <a class="related-card" href="{{ route('documents.show', $d) }}">
            <div class="min-w-0">
              <div class="related-card__title">{{ $d->title }}</div>
              <div class="related-card__meta">{{ collect([$d->code, $d->doc_type])->filter()->implode(' · ') }}</div>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
