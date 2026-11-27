@php
  $path = '/'.ltrim(request()->path(), '/');
  if ($path === '/') { $path = '/'; }
  $isActive = function (string $prefix) use ($path): bool {
      if ($prefix === '/') return $path === '/';
      return $path === $prefix || str_starts_with($path, $prefix.'/');
  };
  $sections = [
    ['no' => '02', 'label' => 'Giới thiệu', 'href' => route('about'), 'blurb' => 'Chức năng, nhiệm vụ, cơ sở vật chất'],
    ['no' => '03', 'label' => 'Tổ chức – nhân sự', 'href' => route('staff.public'), 'blurb' => 'Ban Giám đốc, cán bộ, báo cáo viên'],
    ['no' => '04', 'label' => 'Kế hoạch học tập', 'href' => route('plan'), 'blurb' => 'Kế hoạch năm, chương trình theo nhóm'],
    ['no' => '05', 'label' => 'Tin tức – hoạt động', 'href' => route('posts.index'), 'blurb' => 'Tin bài của Trung tâm'],
    ['no' => '06', 'label' => 'Lịch học – hoạt động', 'href' => route('events.index'), 'blurb' => 'Xem theo tuần, tháng, quý'],
    ['no' => '07', 'label' => 'Văn bản – tài liệu', 'href' => route('documents.public'), 'blurb' => 'Văn bản chỉ đạo, quy chế, hướng dẫn'],
    ['no' => '08', 'label' => 'Thư viện số', 'href' => route('library.public'), 'blurb' => 'Sách điện tử, video, audio'],
    ['no' => '09', 'label' => 'Học tập suốt đời', 'href' => route('lifelong'), 'blurb' => 'Gia đình, dòng họ, cộng đồng học tập'],
    ['no' => '10', 'label' => 'Gương học tập', 'href' => route('exemplary.public'), 'blurb' => 'Những tấm gương tiêu biểu'],
    ['no' => '11', 'label' => 'Hình ảnh – video', 'href' => route('gallery.public'), 'blurb' => 'Album ảnh, phóng sự, video'],
    ['no' => '12', 'label' => 'Đăng ký học', 'href' => route('register.form'), 'blurb' => 'Khảo sát nhu cầu, đăng ký lớp'],
    ['no' => '13', 'label' => 'Phản ánh – góp ý', 'href' => route('feedback.form'), 'blurb' => 'Góp ý, đăng ký cộng tác viên'],
    ['no' => '14', 'label' => 'Liên kết nhanh', 'href' => route('links'), 'blurb' => 'Cổng thông tin, dịch vụ công'],
    ['no' => '15', 'label' => 'Lịch sử địa phương', 'href' => route('heritage.index'), 'blurb' => 'Di tích lịch sử – văn hóa trên địa bàn'],
    ['no' => '16', 'label' => 'Liên hệ', 'href' => route('contact'), 'blurb' => 'Địa chỉ, điện thoại, bản đồ'],
  ];
  $mainNav = [
    ['label' => 'Giới thiệu', 'href' => route('about'), 'prefixes' => ['/gioi-thieu', '/to-chuc-nhan-su', '/ke-hoach'], 'children' => [
      ['label' => 'Giới thiệu', 'href' => route('about'), 'blurb' => 'Chức năng, nhiệm vụ'],
      ['label' => 'Tổ chức – nhân sự', 'href' => route('staff.public'), 'blurb' => 'Ban Giám đốc, cán bộ'],
      ['label' => 'Kế hoạch học tập', 'href' => route('plan'), 'blurb' => 'Kế hoạch năm'],
    ]],
    ['label' => 'Khóa học', 'href' => route('courses.index'), 'prefixes' => ['/khoa-hoc']],
    ['label' => 'Lịch học', 'href' => route('events.index'), 'prefixes' => ['/lich']],
    ['label' => 'Tin tức', 'href' => route('posts.index'), 'prefixes' => ['/tin-tuc', '/thong-bao', '/van-ban', '/hinh-anh-video', '/lich-su-dia-phuong'], 'children' => [
      ['label' => 'Tin tức', 'href' => route('posts.index'), 'blurb' => 'Tin bài hoạt động'],
      ['label' => 'Thông báo', 'href' => route('notices.index'), 'blurb' => 'Tuyển sinh, lịch hoạt động'],
      ['label' => 'Văn bản', 'href' => route('documents.public'), 'blurb' => 'Văn bản chỉ đạo'],
      ['label' => 'Hình ảnh – video', 'href' => route('gallery.public'), 'blurb' => 'Album, phóng sự'],
      ['label' => 'Lịch sử địa phương', 'href' => route('heritage.index'), 'blurb' => 'Di tích văn hóa'],
    ]],
    ['label' => 'Thư viện số', 'href' => route('library.public'), 'prefixes' => ['/thu-vien']],
    ['label' => 'Học tập suốt đời', 'href' => route('lifelong'), 'prefixes' => ['/hoc-tap-suot-doi', '/guong-hoc-tap'], 'children' => [
      ['label' => 'Học tập suốt đời', 'href' => route('lifelong'), 'blurb' => 'Gia đình, cộng đồng'],
      ['label' => 'Gương học tập', 'href' => route('exemplary.public'), 'blurb' => 'Người tốt, việc tốt'],
    ]],
    ['label' => 'Liên hệ', 'href' => route('contact'), 'prefixes' => ['/lien-he', '/lien-ket', '/dang-ky', '/gop-y', '/khao-sat'], 'children' => [
      ['label' => 'Liên hệ', 'href' => route('contact'), 'blurb' => 'Địa chỉ, hotline'],
      ['label' => 'Đăng ký học', 'href' => route('register.form'), 'blurb' => 'Đăng ký lớp'],
      ['label' => 'Khảo sát', 'href' => route('survey.form'), 'blurb' => 'Nhu cầu học tập'],
      ['label' => 'Góp ý', 'href' => route('feedback.form'), 'blurb' => 'Phản ánh'],
      ['label' => 'Liên kết nhanh', 'href' => route('links'), 'blurb' => 'Cổng dịch vụ'],
    ]],
  ];
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@include('public.partials.seo')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
@stack('styles')
</head>
<body class="{{ !empty($adminBar) ? 'has-admin-bar' : '' }}">
@if(!empty($adminBar))
  @include('public.partials.admin-bar', ['bar' => $adminBar])
@endif
<div class="site-topbar">
  <div class="container-site site-topbar__inner">
    <div class="site-topbar__left">
      <a class="site-topbar__link" href="https://dichvucong.gov.vn/" target="_blank" rel="noopener noreferrer">Cổng dịch vụ công</a>
      <a class="site-topbar__link" href="https://trieuphong.quangtri.gov.vn/" target="_blank" rel="noopener noreferrer">Cổng thông tin xã</a>
    </div>
    <div class="site-topbar__right">
      @auth
        @php $role = auth()->user()->role; @endphp
        @if(in_array($role, ['admin', 'reviewer'], true))
          <a class="site-topbar__login" href="{{ route('admin.dashboard') }}">Quản trị</a>
        @elseif($role === 'teacher')
          <a class="site-topbar__login" href="{{ route('teacher.dashboard') }}">Cổng giáo viên</a>
        @elseif($role === 'student')
          <a class="site-topbar__login" href="{{ route('student.dashboard') }}">Cổng học viên</a>
        @endif
      @else
        <a class="site-topbar__login" href="{{ route('login') }}">Đăng nhập / Đăng ký</a>
      @endauth
    </div>
  </div>
</div>

<header class="site-header">
  <div class="container-site site-header__inner">
    @include('public.partials.logo')
    <nav class="site-nav" aria-label="Menu chính">
      @foreach($mainNav as $item)
        @php
          $active = false;
          foreach ($item['prefixes'] as $p) {
            if ($isActive($p)) { $active = true; break; }
          }
        @endphp
        <div class="site-nav__item">
          <a class="site-nav__link {{ $active ? 'is-active' : '' }}" href="{{ $item['href'] }}">
            {{ $item['label'] }}
            @if(!empty($item['children'])) <span aria-hidden="true">▾</span> @endif
          </a>
          @if(!empty($item['children']))
          <div class="site-nav__drop">
            <div class="site-nav__drop-panel">
              @foreach($item['children'] as $child)
              <a href="{{ $child['href'] }}">
                <span>
                  <span class="site-nav__drop-label">{{ $child['label'] }}</span>
                  <span class="site-nav__drop-blurb">{{ $child['blurb'] }}</span>
                </span>
              </a>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      @endforeach
    </nav>
    <div class="site-header__actions">
      <button type="button" class="site-header__menu-btn" id="drawerOpen" aria-label="Mở menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>
</header>

<div class="drawer-overlay" id="drawerOverlay" hidden>
  <aside class="drawer" role="dialog" aria-label="Menu">
    <div class="drawer__head">
      <strong>Menu</strong>
      <button type="button" class="drawer__close" id="drawerClose" aria-label="Đóng">×</button>
    </div>
    <a class="drawer__courses" href="{{ route('courses.index') }}">Danh mục khóa học</a>
    <ul class="drawer__list">
      @foreach($sections as $s)
      <li><a href="{{ $s['href'] }}"><span class="drawer__num">{{ $s['no'] }}</span><span>{{ $s['label'] }}</span></a></li>
      @endforeach
    </ul>
  </aside>
</div>

@if(session('success') && ! View::hasSection('inline_flash'))
  <div class="container-site"><div class="alert-ok" role="status">{{ session('success') }}</div></div>
@endif

<main class="site-main">@yield('content')</main>

@php
  $footerLearnLinks = !empty($setting->footer_learn_links)
    ? $setting->footer_learn_links
    : $setting->defaultLearnLinks();
@endphp
<footer class="site-footer">
  @include('public.partials.rice-stalks', ['class' => 'site-footer__stalks'])
  <div class="container-site site-footer__grid">
    <div class="site-footer__brand">
      <div class="site-logo">
        @if($setting->logoUrl())
          <img class="site-logo__img"
               src="{{ $setting->logoUrl() }}"
               alt="{{ $setting->center_name }}"
               title="{{ $setting->center_name }}"
               width="56" height="56"
               decoding="async">
        @else
          <svg viewBox="0 0 64 64" aria-hidden="true" width="56" height="56">
            <circle cx="32" cy="32" r="30" fill="#9e1519"/>
            <circle cx="32" cy="32" r="25.5" fill="none" stroke="#f5c518" stroke-width="1" stroke-dasharray="1.5 2.5" opacity="0.85"/>
            <circle cx="32" cy="22" r="5" fill="#f5c518"/>
            <path d="M20 31 Q 26 28.5 32 31 L 32 42 Q 26 39.5 20 42 Z" fill="#fff" stroke="#f5c518" stroke-width="1.4"/>
            <path d="M44 31 Q 38 28.5 32 31 L 32 42 Q 38 39.5 44 42 Z" fill="#fff" stroke="#f5c518" stroke-width="1.4"/>
          </svg>
        @endif
        <div>
          <div style="font-size:11px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--rice-300)">{{ $setting->footer_brand_kicker ?: 'Trung tâm Học tập cộng đồng' }}</div>
          <div style="font-family:var(--font-sans);font-size:1.5rem;font-weight:700;color:#fff">{{ $setting->unitTitle() }}</div>
        </div>
      </div>
      @if(!empty($setting->slogan))
        <p class="site-footer__slogan">“{{ $setting->slogan }}”</p>
      @endif
      <ul class="site-footer__contact">
        @if($setting->address)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>{{ $setting->address }}</li>@endif
        @if($setting->hotline)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>{{ $setting->hotline }}</li>@endif
        @if($setting->email)<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>{{ $setting->email }}</li>@endif
      </ul>
      @if(!empty($setting->footer_note))
        <p class="site-footer__note" style="margin-top:1rem;font-size:.875rem;color:#fff">{{ $setting->footer_note }}</p>
      @endif
    </div>
    @if($setting->footer_show_sections)
      <div class="site-footer__nav">
        <h4>Chuyên mục</h4>
        <ul class="site-footer__links">
          @foreach($sections as $s)
            <li><a href="{{ $s['href'] }}">{{ $s['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
    @endif
    @if($setting->footer_show_learn)
      <div class="site-footer__learn">
        <h4>Học tập trực tuyến</h4>
        <ul>
          @foreach($footerLearnLinks as $link)
            <li><a href="{{ $setting->resolveUrl($link['url'] ?? '', 'courses.index') }}">{{ $link['title'] ?? '' }}</a></li>
          @endforeach
        </ul>
        <div class="site-footer__stats" aria-label="Thống kê truy cập">
          <div class="site-footer__stat">
            <strong>{{ $visitTotalFormatted ?? '0' }}</strong>
            <span>Lượt truy cập</span>
          </div>
          <div class="site-footer__stat">
            <strong>{{ $visitTodayFormatted ?? '0' }}</strong>
            <span>Hôm nay</span>
          </div>
        </div>
      </div>
    @endif
  </div>
  <div class="container-site site-footer__bottom">
    <span>{{ $setting->footerCopyrightLine() }}</span>
    @if(!empty($setting->footer_credit))
      <span style="color:#fff">{{ $setting->footer_credit }}</span>
    @endif
  </div>
</footer>

<nav class="mobile-tab" aria-label="Điều hướng nhanh">
  <ul>
    <li><a href="{{ route('home') }}" class="{{ $isActive('/') ? 'is-active' : '' }}"><span class="mobile-tab__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>Trang chủ</a></li>
    <li><a href="{{ route('courses.index') }}" class="{{ $isActive('/khoa-hoc') ? 'is-active' : '' }}"><span class="mobile-tab__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg></span>Khóa học</a></li>
    <li><a href="{{ route('events.index') }}" class="{{ $path === '/lich' || str_starts_with($path, '/lich/') ? 'is-active' : '' }}"><span class="mobile-tab__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>Lịch học</a></li>
    <li><a href="{{ route('register.form') }}" class="{{ $isActive('/dang-ky') ? 'is-active' : '' }}"><span class="mobile-tab__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg></span>Đăng ký</a></li>
    <li><a href="{{ route('login') }}" class="{{ $isActive('/quan-tri') ? 'is-active' : '' }}"><span class="mobile-tab__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>Đăng nhập</a></li>
  </ul>
</nav>

<button type="button" class="back-to-top" id="backToTop" aria-label="Lên đầu trang" hidden>
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<script>
(function () {
  var overlay = document.getElementById('drawerOverlay');
  var openBtn = document.getElementById('drawerOpen');
  var closeBtn = document.getElementById('drawerClose');
  function open() { overlay.hidden = false; overlay.classList.add('is-open'); document.body.style.overflow = 'hidden'; }
  function close() { overlay.classList.remove('is-open'); overlay.hidden = true; document.body.style.overflow = ''; }
  openBtn && openBtn.addEventListener('click', open);
  closeBtn && closeBtn.addEventListener('click', close);
  overlay && overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });

  // Thông báo trang chủ: cuộn lên liên tục
  document.querySelectorAll('[data-notices-ticker]').forEach(function (viewport) {
    var track = viewport.querySelector('.notices-ticker__track');
    if (!track || track.children.length < 2) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    track.innerHTML = track.innerHTML + track.innerHTML;
    var seconds = Math.max(14, track.children.length * 2.2);
    track.style.setProperty('--notices-duration', seconds + 's');
    track.classList.add('is-animated');
  });

  var backBtn = document.getElementById('backToTop');
  if (backBtn) {
    var toggleBack = function () {
      if (window.scrollY > 320) {
        backBtn.hidden = false;
        backBtn.classList.add('is-visible');
      } else {
        backBtn.classList.remove('is-visible');
        backBtn.hidden = true;
      }
    };
    window.addEventListener('scroll', toggleBack, { passive: true });
    toggleBack();
    backBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
})();
</script>
@stack('scripts')
</body>
</html>
