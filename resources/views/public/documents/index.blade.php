@extends('public.layouts.site')
@section('title', 'Văn bản – tài liệu')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Tài liệu',
  'title' => 'Văn bản – tài liệu',
  'description' => 'Văn bản chỉ đạo, quy chế và hướng dẫn của Trung tâm.',
  'crumbs' => [['label' => 'Văn bản']],
])
<div class="container-site page-body">
  <ul class="doc-list">
    @forelse($documents as $d)
      <li>
        <a href="{{ route('documents.show', $d) }}">
          <svg class="icon-inline" style="color:var(--clay-500);margin-top:.15rem;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          <div style="flex:1;min-width:0">
            <div class="doc-list__title">{{ $d->title }}</div>
            <div class="doc-list__meta">{{ $d->code }} · {{ $d->level }} · {{ $d->issue_date?->format('d/m/Y') }} · {{ $d->issuer }}</div>
          </div>
        </a>
      </li>
    @empty
      <li style="padding:1rem" class="text-muted">Đang cập nhật</li>
    @endforelse
  </ul>
  <div class="pagination-wrap">{{ $documents->links() }}</div>
</div>
@endsection
