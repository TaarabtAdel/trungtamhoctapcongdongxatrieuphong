@extends('public.layouts.site')
@section('title', 'Khóa học')
@section('content')
@php
  $q = $q ?? '';
  $nhom = $nhom ?? '';
  $subject = $subject ?? null;
  $level = $level ?? null;
  $subjectSlug = $subjectSlug ?? null;
  $levelSlug = $levelSlug ?? null;
  $subjects = $subjects ?? collect();
  $levels = $levels ?? collect();
  $filterQuery = array_filter([
    'q' => $q !== '' ? $q : null,
    'nhom' => $nhom !== '' ? $nhom : null,
  ]);
@endphp
@include('public.partials.page-hero', [
  'eyebrow' => 'Đào tạo',
  'title' => 'Khóa học trực tuyến & trực tiếp',
  'description' => 'Học video bài giảng, đọc tài liệu và theo dõi tiến độ trên điện thoại.',
  'crumbs' => [['label' => 'Khóa học']],
])
<div class="container-site page-body">
  <form method="get" class="hero-search courses-search" style="max-width:36rem;margin-bottom:1.5rem;box-shadow:none;border:1px solid var(--line)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
    <input type="search" name="q" value="{{ $q }}" placeholder="Tìm khóa học…">
    @if($nhom !== '')<input type="hidden" name="nhom" value="{{ $nhom }}">@endif
    @if($subjectSlug)<input type="hidden" name="linh-vuc" value="{{ $subjectSlug }}">@endif
    @if($levelSlug)<input type="hidden" name="trinh-do" value="{{ $levelSlug }}">@endif
    <button type="submit" class="btn btn-primary btn-md">Tìm</button>
  </form>

  <div class="courses-layout">
    <aside class="courses-sidebar" aria-label="Phân loại khóa học">
      <div class="courses-facet">
        <div class="courses-facet__head">Lĩnh vực</div>
        <ul class="courses-facet__list">
          <li>
            <a class="courses-facet__link {{ ! $subjectSlug ? 'is-active' : '' }}"
               href="{{ route('courses.index', array_filter($filterQuery + ['trinh-do' => $levelSlug])) }}">
              <span>Tất cả</span>
              <span class="courses-facet__count">{{ number_format($totalAll ?? $courses->total(), 0, ',', '.') }}</span>
            </a>
          </li>
          @foreach($subjects as $item)
            <li>
              <a class="courses-facet__link {{ $subjectSlug === $item['slug'] ? 'is-active' : '' }}"
                 href="{{ route('courses.index', array_filter($filterQuery + [
                   'linh-vuc' => $item['slug'],
                   'trinh-do' => $levelSlug,
                 ])) }}">
                <span>{{ $item['name'] }}</span>
                <span class="courses-facet__count">{{ number_format($item['count'], 0, ',', '.') }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      <div class="courses-facet">
        <div class="courses-facet__head">Trình độ</div>
        <ul class="courses-facet__list">
          <li>
            <a class="courses-facet__link {{ ! $levelSlug ? 'is-active' : '' }}"
               href="{{ route('courses.index', array_filter($filterQuery + ['linh-vuc' => $subjectSlug])) }}">
              <span>Tất cả</span>
            </a>
          </li>
          @foreach($levels as $item)
            <li>
              <a class="courses-facet__link {{ $levelSlug === $item['slug'] ? 'is-active' : '' }}"
                 href="{{ route('courses.index', array_filter($filterQuery + [
                   'linh-vuc' => $subjectSlug,
                   'trinh-do' => $item['slug'],
                 ])) }}">
                <span>{{ $item['name'] }}</span>
                <span class="courses-facet__count">{{ number_format($item['count'], 0, ',', '.') }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </aside>

    <div class="courses-main">
      @if($subject || $level)
        <div class="courses-active-filters">
          @if($subject)
            <a class="pill courses-active-filters__chip" href="{{ route('courses.index', array_filter($filterQuery + ['trinh-do' => $levelSlug])) }}">
              {{ $subject }} ×
            </a>
          @endif
          @if($level)
            <a class="pill courses-active-filters__chip" href="{{ route('courses.index', array_filter($filterQuery + ['linh-vuc' => $subjectSlug])) }}">
              {{ $level }} ×
            </a>
          @endif
          <a class="courses-active-filters__clear" href="{{ route('courses.index', $filterQuery) }}">Xóa lọc</a>
        </div>
      @endif

      <div class="grid-3">
        @forelse($courses as $course)
          @include('public.partials.course-card', ['course' => $course])
        @empty
          <p class="empty">Đang cập nhật</p>
        @endforelse
      </div>
      <div class="pagination-wrap">{{ $courses->links() }}</div>
    </div>
  </div>
</div>
@endsection
