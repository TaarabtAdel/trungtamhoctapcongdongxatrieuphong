@extends('public.layouts.site')
@section('title', 'Lịch học – lịch hoạt động')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Lịch',
  'title' => 'Lịch học – lịch hoạt động',
  'description' => 'Lịch các lớp học, hội nghị, tập huấn và hoạt động cộng đồng — lọc theo tuần, tháng, quý hoặc khoảng ngày.',
  'crumbs' => [['label' => 'Lịch học']],
])

@php
  $navBase = array_filter([
    'xem' => $view,
    'loai' => $kind ?: null,
    'tu' => $customRange ? $fromInput : null,
    'den' => $customRange ? $toInput : null,
  ]);
  $showWeek = ($view === 'tuan' && ! $customRange && count($weekDays) > 0);
@endphp

<div class="container-site page-body">
  <div class="cal-toolbar">
    <div class="cal-toolbar__nav">
      <a class="cal-nav-btn" href="{{ route('events.index', array_merge($navBase, ['ngay' => $prevAnchor->toDateString()])) }}" aria-label="Kỳ trước">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
      </a>
      <a class="cal-nav-btn" href="{{ route('events.index', array_merge($navBase, ['ngay' => $nextAnchor->toDateString()])) }}" aria-label="Kỳ sau">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
      </a>
      <a class="cal-nav-btn cal-nav-btn--text" href="{{ route('events.index', array_filter(['xem' => $view, 'loai' => $kind ?: null, 'ngay' => $today])) }}">Hôm nay</a>
      <h2 class="cal-toolbar__title">{{ $periodTitle }}</h2>
    </div>

    <div class="cal-tabs" role="tablist" aria-label="Khung thời gian">
      @foreach (['tuan' => 'Tuần', 'thang' => 'Tháng', 'quy' => 'Quý', 'sap-toi' => 'Sắp tới'] as $key => $label)
        <a class="cal-tabs__item {{ ($view === $key && ! $customRange) ? 'is-active' : '' }}"
           href="{{ route('events.index', array_filter(['xem' => $key, 'loai' => $kind ?: null, 'ngay' => $anchor->toDateString()])) }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  <form method="get" class="cal-filter" action="{{ route('events.index') }}">
    <input type="hidden" name="xem" value="{{ $view }}">
    <div class="cal-filter__fields">
      <label class="cal-filter__field">
        <span>Từ ngày</span>
        <input type="date" name="tu" value="{{ $fromInput }}" class="cal-filter__input">
      </label>
      <label class="cal-filter__field">
        <span>Đến ngày</span>
        <input type="date" name="den" value="{{ $toInput }}" class="cal-filter__input">
      </label>
      <label class="cal-filter__field">
        <span>Loại lịch</span>
        <select name="loai" class="cal-filter__input">
          <option value="">Mọi loại</option>
          @foreach ($kindLabels as $k => $label)
            <option value="{{ $k }}" @selected($kind === $k)>{{ $label }}</option>
          @endforeach
        </select>
      </label>
    </div>
    <div class="cal-filter__actions">
      <button type="submit" class="btn btn-primary btn-md">Lọc lịch</button>
      @if ($customRange || $kind)
        <a href="{{ route('events.index', ['xem' => $view, 'ngay' => $today]) }}" class="btn btn-outline btn-md">Xóa lọc</a>
      @endif
    </div>
  </form>

  <div class="cal-legend">
    @foreach ($kindLabels as $k => $label)
      <span class="cal-legend__item"><i class="cal-dot cal-dot--{{ $k }}"></i>{{ $label }}</span>
    @endforeach
  </div>

  @if ($showWeek)
    <div class="cal-week">
      @foreach ($weekDays as $day)
        @php
          $d = \Illuminate\Support\Carbon::parse($day);
          $isToday = $day === $today;
          $dayEvents = $eventsByDate->get($day, collect());
          $dowLabel = $weekdayLong[$d->dayOfWeek].($isToday ? ' · Hôm nay' : '');
        @endphp
        <article class="cal-week__day {{ $isToday ? 'is-today' : '' }}">
          <header class="cal-week__head">
            <div class="cal-week__dow">{{ $dowLabel }}</div>
            <div class="cal-week__date">{{ $d->format('d/m') }}</div>
          </header>
          <div class="cal-week__body">
            @forelse ($dayEvents as $e)
              @include('public.partials.event-row', ['event' => $e, 'kindLabels' => $kindLabels])
            @empty
              <p class="cal-empty">Đang cập nhật</p>
            @endforelse
          </div>
        </article>
      @endforeach
    </div>
  @else
    <div class="cal-list">
      @php $lastDate = null; @endphp
      @forelse ($events as $e)
        @php
          $dateKey = optional($e->event_date)->toDateString();
        @endphp
        @if ($dateKey !== $lastDate)
          @php
            $d = $e->event_date;
            $isToday = $dateKey === $today;
            $lastDate = $dateKey;
            $dowLabel = $weekdayLong[$d->dayOfWeek].($isToday ? ' · Hôm nay' : '');
          @endphp
          <div class="cal-list__date {{ $isToday ? 'is-today' : '' }}">
            <span class="cal-list__dow">{{ $dowLabel }}</span>
            <span class="cal-list__num">{{ $d->format('d/m/Y') }}</span>
          </div>
        @endif
        @include('public.partials.event-row', ['event' => $e, 'kindLabels' => $kindLabels])
      @empty
        <p class="empty">Đang cập nhật</p>
      @endforelse
    </div>
  @endif

  @if ($events->hasPages())
    <div class="pagination-wrap">{{ $events->links() }}</div>
  @elseif ($events->total() > 0)
    <p class="cal-count">{{ $events->total() }} lịch trong khoảng này</p>
  @endif
</div>
@endsection
