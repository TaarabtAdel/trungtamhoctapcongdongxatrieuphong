@php
  $portal = $portal ?? 'student';
  $menuKey = $portal === 'teacher' ? 'teacher_menu' : 'student_menu';
  $dashboardRoute = $portal === 'teacher' ? 'teacher.dashboard' : 'student.dashboard';
  $portalLabel = $portal === 'teacher' ? 'GIÁO VIÊN' : 'HỌC VIÊN';
  $roleLabels = [
    'admin' => 'Quản trị',
    'reviewer' => 'Biên tập / duyệt',
    'teacher' => 'Giáo viên',
    'student' => 'Học viên',
  ];
  $user = auth()->user();
  $display = $user?->displayLabel();
  $initials = collect(preg_split('/\s+/', trim((string) $display) ?: 'A'))
    ->filter()
    ->take(-2)
    ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
    ->implode('');
  $shortMark = $setting->shortMark();
  $subtitle = '';
  if ($portal === 'student' && $user?->student) {
    $subtitle = 'Học viên'.($user->student->village ? ' · '.$user->student->village : '');
  } elseif ($portal === 'teacher' && $user?->teacher) {
    $subtitle = $user->teacher->title ?: 'Giáo viên';
  } else {
    $subtitle = $roleLabels[$user?->role] ?? '';
  }
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $portal === 'student' ? '#1b5e4a' : '#1f4e79' }}">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicon')
    <title>@yield('title', $portalLabel) — {{ $setting->short_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @stack('styles')
</head>
<body class="admin-body portal-body portal-{{ $portal }}">
<div class="admin-shell" id="adminShell">
    <div class="admin-backdrop" id="adminBackdrop" hidden></div>

    <aside class="admin-sidebar" aria-label="Menu {{ $portalLabel }}">
        <a href="{{ route($dashboardRoute) }}" class="admin-sidebar__brand">
            <span class="admin-sidebar__mark">{{ $shortMark }}</span>
            <span>
                <span class="admin-sidebar__kicker d-block">{{ $portalLabel }}</span>
                <span class="admin-sidebar__name d-block">{{ $setting->short_name }}</span>
            </span>
        </a>
        <nav class="admin-sidebar__nav">
            @foreach (config($menuKey) as $group)
                <div class="admin-nav-group">
                    <div class="admin-nav-group__title">{{ $group['title'] }}</div>
                    @foreach ($group['children'] as $item)
                        @php $active = request()->routeIs(...($item['active'] ?? [$item['route']])); @endphp
                        <a class="admin-nav-link {{ $active ? 'is-active' : '' }}" href="{{ route($item['route']) }}">
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="portal-sidebar-foot px-3 pb-3">
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light btn-block">← Về cổng thông tin</a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar__left">
                <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Mở menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="admin-topbar__title">
                    Hệ thống quản lý học tập · {{ $setting->center_name }}
                    <span class="text-muted font-weight-normal"> / @yield('crumb', 'Tổng quan')</span>
                </div>
            </div>
            <div class="admin-topbar__actions">
                <div class="admin-user-chip" title="{{ $user?->email }}">
                    <span class="admin-user-chip__avatar">{{ $initials ?: 'A' }}</span>
                    <span>
                        <strong>{{ $display }}</strong>
                        <span class="admin-user-chip__role d-block">{{ $subtitle }}</span>
                    </span>
                </div>
                <form method="post" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary">Đăng xuất</button>
                </form>
            </div>
        </header>

        <div class="admin-page">
            @hasSection('page_title')
                @include('admin.partials.page-toolbar', [
                    'title' => trim($__env->yieldContent('page_title')),
                    'subtitle' => trim($__env->yieldContent('page_subtitle')),
                    'actions' => trim($__env->yieldContent('page_actions')),
                ])
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script src="{{ asset('js/admin-image-crop.js') }}"></script>
<script>
window.tthtcdInitEditor = function (selector) {
  if (!window.tinymce) return;
  tinymce.init({
    selector: selector || 'textarea.rich-editor',
    height: 360,
    menubar: false,
    plugins: 'lists link image table code autoresize',
    toolbar: 'undo redo | bold italic | bullist numlist | link | removeformat code',
    branding: false,
    promotion: false,
  });
};
window.tthtcdInitSelect2 = function (selector) {
  $(selector || 'select.select2').each(function () {
    var $el = $(this);
    if (!$el.is('select') || $el.hasClass('select2-hidden-accessible')) return;
    $el.select2({ theme: 'bootstrap4', width: '100%', allowClear: true });
  });
};
(function () {
  var shell = document.getElementById('adminShell');
  var backdrop = document.getElementById('adminBackdrop');
  var toggle = document.getElementById('adminMenuToggle');
  function openMenu() { shell.classList.add('is-sidebar-open'); backdrop.hidden = false; }
  function closeMenu() { shell.classList.remove('is-sidebar-open'); backdrop.hidden = true; }
  toggle && toggle.addEventListener('click', function () {
    shell.classList.contains('is-sidebar-open') ? closeMenu() : openMenu();
  });
  backdrop && backdrop.addEventListener('click', closeMenu);
  tthtcdInitSelect2();
})();
</script>
@stack('scripts')
</body>
</html>
