@extends('public.layouts.site')
@section('title', $course->title)
@section('content')
@php
  $modeLabels = ['truc-tuyen' => 'Trực tuyến', 'truc-tiep' => 'Trực tiếp', 'ket-hop' => 'Kết hợp'];
  $cta = $course->primaryCta();
  $deliveryLabels = \App\Support\AdminLabels::courseDeliveries();
  $accessLabels = \App\Support\AdminLabels::courseAccessModes();
@endphp
@include('public.partials.page-hero', [
  'eyebrow' => 'Khóa học',
  'title' => $course->title,
  'crumbs' => [
    ['label' => 'Khóa học', 'href' => route('courses.index')],
    ['label' => \Illuminate\Support\Str::limit($course->title, 40)],
  ],
])
<div class="container-site page-body">
  <div class="content-prose content-prose--wide" style="margin:0;max-width:none">
    @include('public.partials.entry-meta', [
      'date' => $course->created_at,
      'author' => $course->teacher?->name,
      'authorLabel' => 'Giáo viên',
      'category' => $course->subject ?: ($course->programGroup?->short_title ?: $course->programGroup?->title),
      'views' => $course->views,
      'extra' => array_filter([
        $course->subject ? ['icon' => 'tag', 'label' => 'Lĩnh vực', 'value' => $course->subject] : null,
        $course->level ? ['icon' => 'tag', 'label' => 'Trình độ', 'value' => $course->level] : null,
        ['icon' => 'tag', 'label' => 'Hình thức', 'value' => $modeLabels[$course->mode] ?? $course->mode],
        ($course->delivery ?? null) ? ['icon' => 'tag', 'label' => 'Vận hành', 'value' => $deliveryLabels[$course->delivery] ?? $course->delivery] : null,
        ($course->access ?? null) ? ['icon' => 'tag', 'label' => 'Truy cập', 'value' => $accessLabels[$course->access] ?? $course->access] : null,
        $course->isExternal() ? ['icon' => 'tag', 'label' => 'Nguồn', 'value' => 'Nguồn ngoài'] : null,
        $course->hours ? ['icon' => 'tag', 'label' => 'Số giờ', 'value' => $course->hours.' giờ'] : null,
      ]),
    ])
    <div class="mb-4">@safeHtml($course->summary)</div>
    @if($course->objectives)
      <h2 style="font-size:1.25rem;color:var(--forest-900);margin:1.5rem 0 .75rem">Mục tiêu</h2>
      <ul style="padding-left:1.25rem;list-style:disc" class="space-y-2">
        @foreach($course->objectives as $o)<li>{{ $o }}</li>@endforeach
      </ul>
    @endif
    @if($course->lessons)
      <h2 style="font-size:1.25rem;color:var(--forest-900);margin:1.5rem 0 .75rem">Bài học</h2>
      <ol style="padding-left:1.25rem" class="space-y-2">
        @foreach($course->lessons as $l)
          <li><strong>{{ $l['title'] ?? '' }}</strong> <span class="text-muted" style="font-size:.85rem">({{ $l['type'] ?? '' }} · {{ $l['duration'] ?? '' }})</span></li>
        @endforeach
      </ol>
    @endif
    <div class="mt-4">
      @if($cta['disabled'] || ! $cta['url'])
        <button class="btn btn-gold btn-md" type="button" disabled>{{ $cta['label'] }}</button>
      @else
        <a class="btn btn-gold btn-md"
           href="{{ $cta['url'] }}"
           @if($cta['external']) target="_blank" rel="noopener" @endif>
          {{ $cta['label'] }}
        </a>
      @endif
      @if(!empty($cta['hint']))
        <p class="text-muted" style="font-size:.875rem;margin:.5rem 0 0">{{ $cta['hint'] }}</p>
      @endif
      @if(!empty($cta['needs_auth']) && ! auth()->check())
        <p style="font-size:.875rem;margin:.35rem 0 0">
          <a href="{{ route('login') }}">Đăng nhập</a>
          ·
          <a href="{{ route('register.account') }}">Đăng ký tài khoản</a>
        </p>
      @endif
    </div>
  </div>
</div>
@endsection
