@extends('public.layouts.site')
@section('title', 'Liên kết nhanh')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Tiện ích',
  'title' => 'Liên kết nhanh',
  'description' => 'Cổng thông tin, dịch vụ công và học liệu hữu ích.',
  'crumbs' => [
    ['label' => 'Liên hệ', 'href' => route('contact')],
    ['label' => 'Liên kết nhanh'],
  ],
])
@php
  $pageLinks = optional(\App\Models\Page::byKey('links'))->links;
  $links = $pageLinks ?: ($setting->quick_links ?: [
    ['title' => 'Cổng DVCQG', 'url' => 'https://dichvucong.gov.vn', 'blurb' => 'Dịch vụ công quốc gia'],
    ['title' => 'VNeID', 'url' => 'https://vneid.gov.vn', 'blurb' => 'Định danh điện tử'],
    ['title' => 'Cổng thông tin Quảng Trị', 'url' => 'https://quangtri.gov.vn', 'blurb' => 'UBND tỉnh Quảng Trị'],
    ['title' => 'Thư viện số TTHTCĐ', 'url' => route('library.public'), 'blurb' => 'Học liệu mở của Trung tâm'],
  ]);
@endphp
<div class="container-site page-body">
  <div class="grid-2">
    @foreach($links as $link)
      @php $href = $link['url'] ?? '#'; @endphp
      <a class="card-soft" style="padding:1.25rem;display:block" href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif>
        <h2 style="font-size:1.1rem;color:var(--forest-900)">{{ $link['title'] ?? 'Liên kết' }}</h2>
        @if(!empty($link['blurb']))
          <p class="text-muted mt-2" style="font-size:.875rem">{{ $link['blurb'] }}</p>
        @endif
        <span class="more-link mt-3">Mở liên kết →</span>
      </a>
    @endforeach
  </div>
</div>
@endsection
