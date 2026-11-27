@extends('public.layouts.site')
@section('title', $setting->center_name)
@section('content')
@php
  $heroLines = preg_split("/\r\n|\n|\r/", (string) $setting->hero_title) ?: [$setting->center_name];
  $weekdayShort = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
  $quickLinks = [
    ['label' => 'Đăng ký học', 'href' => route('register.form'), 'icon' => 'register'],
    ['label' => 'Khóa học', 'href' => route('courses.index'), 'icon' => 'courses'],
    ['label' => 'Lịch học', 'href' => route('events.index'), 'icon' => 'calendar'],
    ['label' => 'Thư viện số', 'href' => route('library.public'), 'icon' => 'library'],
    ['label' => 'Khảo sát nhu cầu', 'href' => route('survey.form'), 'icon' => 'survey'],
    ['label' => 'Góp ý, phản ánh', 'href' => route('feedback.form'), 'icon' => 'feedback'],
  ];
@endphp

{{-- Banner giữ nguyên --}}
<section class="home-hero">
  <img class="home-hero__bg"
       src="{{ $setting->heroImageUrl() }}"
       alt="{{ $setting->center_name }}"
       title="{{ $setting->center_name }}"
       width="1920" height="1080"
       fetchpriority="high"
       decoding="async">
  <div class="home-hero__overlay-bk"></div>
  <div class="container-site home-hero__grid">
    <div class="home-hero__copy animate-fade-up">
      @if($setting->hero_eyebrow)
        <span class="eyebrow eyebrow-light">{{ $setting->hero_eyebrow }}</span>
      @endif
      <h1>
        {{ $heroLines[0] ?? '' }}
        @if(!empty($heroLines[1]))
          <span class="hero-line2">{{ $heroLines[1] }}</span>
        @endif
      </h1>
      @if($setting->hero_subtitle)
        <p class="home-hero__sub">{{ $setting->hero_subtitle }}</p>
      @endif
      @if($setting->hero_show_search)
        <form class="hero-search" action="{{ route('courses.index') }}" method="get">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          <input type="search" name="q" placeholder="Bạn muốn học gì? Ví dụ: VNeID, lúa hữu cơ…">
          <button type="submit" class="btn btn-primary btn-md">Tìm khóa học</button>
        </form>
      @endif
      @if($setting->hero_cta1_label || $setting->hero_cta2_label)
        <div class="home-hero__ctas">
          @if($setting->hero_cta1_label)
            <a class="btn btn-gold btn-md" href="{{ $setting->resolveUrl($setting->hero_cta1_url, 'register.form') }}">{{ $setting->hero_cta1_label }}</a>
          @endif
          @if($setting->hero_cta2_label)
            <a class="btn btn-light btn-md" href="{{ $setting->resolveUrl($setting->hero_cta2_url, 'events.index') }}">{{ $setting->hero_cta2_label }}</a>
          @endif
        </div>
      @endif
    </div>
    @if($setting->hero_show_upcoming)
      <aside class="home-hero__aside animate-fade-up">
        <div class="upcoming-card">
          <div class="upcoming-card__head">
            <h2>Sắp diễn ra</h2>
            <a class="more-link" href="{{ route('events.index') }}">Toàn bộ lịch →</a>
          </div>
          @forelse($upcoming as $ev)
            @php $d = $ev->event_date; @endphp
            <div class="upcoming-row">
              <div class="upcoming-date">
                <div class="upcoming-date__dow">{{ $weekdayShort[$d->dayOfWeek] }}</div>
                <div class="upcoming-date__day">{{ $d->format('d') }}</div>
              </div>
              <div>
                <div class="upcoming-meta">{{ substr((string) $ev->start_time, 0, 5) }} · {{ $ev->location ?: 'Trung tâm' }}</div>
                <div class="upcoming-title">{{ $ev->title }}</div>
              </div>
            </div>
          @empty
            <p class="text-muted" style="font-size:.875rem">Đang cập nhật</p>
          @endforelse
        </div>
      </aside>
    @endif
  </div>
</section>

{{-- Lối tắt nhanh (theo mockup) --}}
<section class="home-quick home-section container-site">
  <div class="home-quick__grid">
    @foreach($quickLinks as $link)
      <a class="home-quick__item" href="{{ $link['href'] }}">
        <span class="home-quick__icon" aria-hidden="true">
          @if($link['icon'] === 'register')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
          @elseif($link['icon'] === 'courses')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          @elseif($link['icon'] === 'calendar')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          @elseif($link['icon'] === 'library')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 7h8M8 11h6"/></svg>
          @elseif($link['icon'] === 'survey')
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
          @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          @endif
        </span>
        <span class="home-quick__label">{{ $link['label'] }}</span>
      </a>
    @endforeach
  </div>
</section>

{{-- Tin tức + Thông báo --}}
<section class="container-site home-news-section home-section">
  @include('public.partials.section-heading', [
    'eyebrow' => 'Tin tức – hoạt động',
    'title' => 'Tin tức & thông báo',
    'actionHref' => route('posts.index'),
    'actionLabel' => 'Tất cả tin bài',
  ])
  <div class="home-news">
    <div class="home-news__main">
      @if($featured)
        @php $fImg = $featured->image ? (str_starts_with($featured->image, 'http') ? $featured->image : asset('storage/'.$featured->image)) : asset('images/hero.jpg'); @endphp
        <a class="home-news__featured" href="{{ $featured->publicUrl() }}">
          <div class="home-news__featured-media">
            <img src="{{ $fImg }}"
                 alt="{{ $featured->title }}"
                 title="{{ $featured->title }}"
                 width="640" height="400"
                 loading="eager"
                 decoding="async">
          </div>
          <div class="home-news__featured-body">
            <span class="home-news__tag">Tin nổi bật</span>
            <h3>{{ $featured->title }}</h3>
            @if($featured->summary)
              <p class="line-clamp-3">{{ $featured->summary }}</p>
            @endif
            <span class="home-news__meta">{{ $featured->categoryLabel() }} · {{ $featured->published_date?->format('d/m/Y') }}</span>
          </div>
        </a>
      @endif
      @if($sideNews->isNotEmpty())
        <div class="home-news-owl-wrap" aria-label="Tin bài liên quan">
          <button type="button" class="home-news-owl-btn home-news-owl-btn--prev" id="homeNewsOwlPrev" aria-label="Tin trước">‹</button>
          <button type="button" class="home-news-owl-btn home-news-owl-btn--next" id="homeNewsOwlNext" aria-label="Tin sau">›</button>
          <div class="owl-carousel home-news-owl" id="homeNewsOwl">
            @foreach($sideNews as $post)
              @php $img = $post->image ? (str_starts_with($post->image, 'http') ? $post->image : asset('storage/'.$post->image)) : asset('images/hero.jpg'); @endphp
              <div class="item">
                <a class="home-news__card" href="{{ $post->publicUrl() }}">
                  <img src="{{ $img }}"
                       alt="{{ $post->title }}"
                       title="{{ $post->title }}"
                       width="400" height="240"
                       loading="lazy"
                       decoding="async">
                  <div class="home-news__card-body">
                    <div class="home-news__meta">{{ $post->categoryLabel() }} · {{ $post->published_date?->format('d/m/Y') }}</div>
                    <div class="home-news__card-title line-clamp-2">{{ $post->title }}</div>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
    <aside class="home-news__aside">
      <div class="notices-panel">
        <div class="home-news__aside-head">
          <h3>Thông báo</h3>
          <a class="more-link" href="{{ route('notices.index') }}">Xem thêm →</a>
        </div>
        @if($notices->isNotEmpty())
          <div class="notices-ticker" data-notices-ticker aria-label="Thông báo cuộn">
            <ul class="notices-ticker__track">
              @foreach($notices as $n)
                <li>
                  <a href="{{ $n->publicUrl() }}">
                    @include('public.partials.date-stamp', ['date' => $n->published_date ?? now()])
                    <span class="line-clamp-2">{{ $n->title }}</span>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        @else
          <p class="text-muted" style="font-size:.875rem;margin:0">Đang cập nhật</p>
        @endif
      </div>

      <div class="home-exemplary">
        <div class="home-news__aside-head">
          <h3>Gương học tập tiêu biểu</h3>
          <a class="more-link" href="{{ route('exemplary.public') }}">Xem tất cả →</a>
        </div>
        @if($exemplaries->isNotEmpty())
          <div class="home-exemplary__slider" data-exemplary-slider>
            <div class="home-exemplary__viewport">
              <div class="home-exemplary__track">
                @foreach($exemplaries as $ex)
                  @php
                    $exAvatar = $ex->avatar
                      ? (str_starts_with($ex->avatar, 'http') ? $ex->avatar : asset('storage/'.$ex->avatar))
                      : asset('storage/placeholders/avatar-400x400.jpg');
                  @endphp
                  <div class="home-exemplary__slide">
                    <a class="home-exemplary__card" href="{{ route('exemplary.show', $ex) }}">
                      <img class="home-exemplary__avatar"
                           src="{{ $exAvatar }}"
                           alt="{{ $ex->name }}"
                           title="{{ $ex->name }}"
                           width="88" height="88"
                           loading="lazy"
                           decoding="async">
                      <div class="min-w-0">
                        <div class="home-exemplary__cat">{{ $ex->category }}@if($ex->village) · {{ $ex->village }}@endif</div>
                        <div class="home-exemplary__name">{{ $ex->name }}</div>
                        <div class="home-exemplary__headline">{{ $ex->headline ?: \Illuminate\Support\Str::limit(strip_tags($ex->story), 90) }}</div>
                      </div>
                    </a>
                  </div>
                @endforeach
              </div>
            </div>
            @if($exemplaries->count() > 1)
              <div class="home-exemplary__nav">
                <button type="button" class="home-exemplary__btn" data-exemplary-prev aria-label="Gương trước">‹</button>
                <div class="home-exemplary__dots" data-exemplary-dots></div>
                <button type="button" class="home-exemplary__btn" data-exemplary-next aria-label="Gương sau">›</button>
              </div>
            @endif
          </div>
        @else
          <p class="text-muted" style="font-size:.875rem;margin:0">Đang cập nhật</p>
        @endif
      </div>
    </aside>
  </div>
</section>

{{-- Khóa học đang mở --}}
<section class="home-courses home-section border-y-line">
  <div class="container-site">
    @include('public.partials.section-heading', [
      'eyebrow' => 'Học trực tuyến & trực tiếp',
      'title' => 'Khóa học đang mở',
      'description' => 'Học video bài giảng, đọc tài liệu và làm bài kiểm tra ngay trên điện thoại.',
      'actionHref' => route('courses.index'),
      'actionLabel' => 'Danh mục khóa học',
    ])
    @if($courseSubjects->isNotEmpty())
      <div class="flex-pills">
        <a class="pill is-active" href="{{ route('courses.index') }}">Tất cả</a>
        @foreach($courseSubjects as $subject)
          <a class="pill" href="{{ route('courses.index', ['linh-vuc' => $subject['slug']]) }}">{{ $subject['name'] }}</a>
        @endforeach
      </div>
    @endif
    @if($courses->isNotEmpty())
      <div class="home-courses-owl-wrap" aria-label="Khóa học trên mobile">
        <button type="button" class="home-courses-owl-btn home-courses-owl-btn--prev" id="homeCoursesOwlPrev" aria-label="Khóa trước">‹</button>
        <button type="button" class="home-courses-owl-btn home-courses-owl-btn--next" id="homeCoursesOwlNext" aria-label="Khóa sau">›</button>
        <div class="owl-carousel home-courses-owl" id="homeCoursesOwl">
          @foreach($courses as $course)
            <div class="item">@include('public.partials.course-card', ['course' => $course])</div>
          @endforeach
        </div>
      </div>
      <div class="home-courses__grid">
        @foreach($courses as $course)
          @include('public.partials.course-card', ['course' => $course])
        @endforeach
      </div>
    @else
      <p class="empty">Đang cập nhật</p>
    @endif
  </div>
</section>

{{-- Lịch tuần này --}}
<section class="container-site home-week home-section">
  @include('public.partials.section-heading', [
    'eyebrow' => 'Lịch học – lịch hoạt động',
    'title' => 'Lịch tuần này',
    'actionHref' => route('events.index'),
    'actionLabel' => 'Xem lịch tháng',
  ])
  <div class="week-grid no-scrollbar">
    @foreach($weekDays as $day)
      @php
        $d = \Illuminate\Support\Carbon::parse($day);
        $isToday = $day === $today;
        $items = $weekEvents->get($day, collect());
      @endphp
      <div class="week-day {{ $isToday ? 'is-today' : '' }}">
        <div style="display:flex;justify-content:space-between;align-items:baseline">
          <span class="week-day__dow">{{ $weekdayShort[$d->dayOfWeek] }}</span>
          <span class="week-day__num">{{ $d->format('d') }}</span>
        </div>
        @forelse($items as $it)
          <a class="week-day__item" href="{{ route('events.index') }}">
            <span class="week-day__time">{{ substr((string) $it->start_time, 0, 5) }}</span>
            <span class="line-clamp-2" style="display:block;margin-top:.125rem;font-weight:600">{{ $it->title }}</span>
          </a>
        @empty
          <p class="week-day__empty">Không có lịch</p>
        @endforelse
      </div>
    @endforeach
  </div>
</section>

<section class="container-site home-two-col home-section">
  <div class="home-two-col__col">
    @include('public.partials.section-heading', [
      'eyebrow' => 'Thư viện số',
      'title' => 'Học liệu mở, miễn phí',
      'actionHref' => route('library.public'),
      'actionLabel' => 'Vào thư viện',
    ])
    <div class="home-library-grid">
      @forelse($library as $item)
        <a class="card-soft home-library-item" href="{{ route('library.show', $item) }}">
          <div class="home-library-item__cover">
            @if($item->coverUrl())
              <img src="{{ $item->coverUrl() }}" alt="" loading="lazy" decoding="async">
            @else
              <span>Ebook</span>
            @endif
          </div>
          <div class="home-library-item__body">
            <div class="line-clamp-2" style="font-size:.875rem;font-weight:600">{{ $item->title }}</div>
            <div class="home-library-item__author text-muted mt-1">{{ $item->author ?: 'Thư viện số' }}</div>
          </div>
        </a>
      @empty
        <p class="empty">Đang cập nhật</p>
      @endforelse
    </div>
  </div>
  <div class="home-two-col__col">
    @include('public.partials.section-heading', [
      'eyebrow' => 'Văn bản – tài liệu',
      'title' => 'Văn bản mới ban hành',
      'actionHref' => route('documents.public'),
      'actionLabel' => 'Tra cứu văn bản',
    ])
    <ul class="doc-list home-doc-list">
      @forelse($documents as $d)
        <li>
          <a href="{{ route('documents.show', $d) }}">
            <svg class="icon-inline" style="color:var(--clay-500);margin-top:.1rem;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            <div style="flex:1;min-width:0">
              <div class="doc-list__title line-clamp-1">{{ $d->title }}</div>
              <div class="doc-list__meta">{{ $d->code }} · {{ $d->issue_date?->format('d/m/Y') }} · {{ $d->issuer }}</div>
            </div>
          </a>
        </li>
      @empty
        <li style="padding:.65rem 0.85rem" class="text-muted">Đang cập nhật</li>
      @endforelse
    </ul>
  </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>
<script>
(function ($) {
  var $news = $('#homeNewsOwl');
  if ($news.length) {
    $news.owlCarousel({
      loop: $news.find('.item').length > 3,
      margin: 16,
      nav: false,
      dots: false,
      autoplay: true,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      smartSpeed: 450,
      responsive: {
        0: { items: 1 },
        560: { items: 2 },
        900: { items: 3 }
      }
    });
    $('#homeNewsOwlPrev').on('click', function () { $news.trigger('prev.owl.carousel'); });
    $('#homeNewsOwlNext').on('click', function () { $news.trigger('next.owl.carousel'); });
  }

  var $courses = $('#homeCoursesOwl');
  if ($courses.length) {
    $courses.owlCarousel({
      loop: $courses.find('.item').length > 1,
      margin: 14,
      nav: false,
      dots: false,
      autoplay: true,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      smartSpeed: 450,
      responsive: {
        0: { items: 1 },
        560: { items: 2 }
      }
    });
    $('#homeCoursesOwlPrev').on('click', function () { $courses.trigger('prev.owl.carousel'); });
    $('#homeCoursesOwlNext').on('click', function () { $courses.trigger('next.owl.carousel'); });
  }
})(jQuery);

(function () {
  document.querySelectorAll('[data-exemplary-slider]').forEach(function (root) {
    var track = root.querySelector('.home-exemplary__track');
    var slides = root.querySelectorAll('.home-exemplary__slide');
    var dotsWrap = root.querySelector('[data-exemplary-dots]');
    var prev = root.querySelector('[data-exemplary-prev]');
    var next = root.querySelector('[data-exemplary-next]');
    if (!track || slides.length < 2) return;

    var i = 0;
    var n = slides.length;
    var timer = null;

    function go(to) {
      i = (to + n) % n;
      track.style.transform = 'translateX(' + (-i * 100) + '%)';
      if (dotsWrap) {
        dotsWrap.querySelectorAll('.home-exemplary__dot').forEach(function (d, k) {
          d.classList.toggle('is-active', k === i);
        });
      }
    }

    if (dotsWrap) {
      for (var k = 0; k < n; k++) {
        (function (idx) {
          var b = document.createElement('button');
          b.type = 'button';
          b.className = 'home-exemplary__dot' + (idx === 0 ? ' is-active' : '');
          b.setAttribute('aria-label', 'Slide ' + (idx + 1));
          b.addEventListener('click', function () { go(idx); restart(); });
          dotsWrap.appendChild(b);
        })(k);
      }
    }

    function restart() {
      if (timer) clearInterval(timer);
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      timer = setInterval(function () { go(i + 1); }, 5000);
    }

    prev && prev.addEventListener('click', function () { go(i - 1); restart(); });
    next && next.addEventListener('click', function () { go(i + 1); restart(); });
    root.addEventListener('mouseenter', function () { if (timer) clearInterval(timer); });
    root.addEventListener('mouseleave', restart);
    go(0);
    restart();
  });
})();
</script>
@endpush
