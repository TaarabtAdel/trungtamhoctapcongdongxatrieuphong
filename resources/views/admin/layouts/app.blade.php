@php
  $roleLabels = config('tthtcd.role_labels', []);
  $user = auth()->user();
  $display = $user?->display_name ?: $user?->name;
  $initials = collect(preg_split('/\s+/', trim((string) $display) ?: 'A'))
    ->filter()
    ->take(-2)
    ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
    ->implode('');
  $shortMark = $setting->shortMark();
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1f4e79">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicon')
    <title>@yield('title', 'Quản trị') — {{ $setting->short_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
<div class="admin-shell" id="adminShell">
    <div class="admin-backdrop" id="adminBackdrop" hidden></div>

    <aside class="admin-sidebar" aria-label="Menu quản trị">
        <a href="{{ route('admin.dashboard') }}" class="admin-sidebar__brand">
            <span class="admin-sidebar__mark">{{ $shortMark }}</span>
            <span>
                <span class="admin-sidebar__kicker d-block">CMS · LMS</span>
                <span class="admin-sidebar__name d-block">{{ $setting->short_name }}</span>
            </span>
        </a>
        <nav class="admin-sidebar__nav">
            @foreach (config('admin_menu') as $group)
                <div class="admin-nav-group">
                    <div class="admin-nav-group__title">{{ $group['title'] }}</div>
                    @foreach ($group['children'] as $item)
                        @php
                          $itemRoles = $item['roles'] ?? null;
                          if (is_array($itemRoles) && ! in_array($user?->role, $itemRoles, true)) {
                              continue;
                          }
                          if (! \App\Support\AdminPermissions::can($user, $item['route'])) {
                              continue;
                          }
                          $active = request()->routeIs(...($item['active'] ?? [$item['route']]));
                          if (! $active && ! empty($item['kind']) && request()->routeIs('admin.posts.*')) {
                              $routePost = request()->route('post');
                              $active = $routePost && $routePost->kind === $item['kind'];
                          }
                        @endphp
                        <a class="admin-nav-link {{ $active ? 'is-active' : '' }}" href="{{ route($item['route']) }}">
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar__left">
                <button type="button" class="admin-menu-toggle" id="adminMenuToggle" aria-label="Mở menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="admin-topbar__title">{{ $setting->center_name }}</div>
            </div>
            <div class="admin-topbar__actions">
                <div class="admin-user-chip" title="{{ $user?->email }}">
                    <span class="admin-user-chip__avatar">{{ $initials ?: 'A' }}</span>
                    <span>
                        <strong>{{ $display }}</strong>
                        <span class="admin-user-chip__role d-block">{{ $roleLabels[$user?->role] ?? $user?->role }}</span>
                    </span>
                </div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem website ↗</a>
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
                    <button type="button" class="close" data-dismiss="alert" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{!! nl2br(e(session('error'))) !!}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @yield('content')

            <div class="status-bar">
                <span>
                    {{ $display }} · {{ $roleLabels[$user?->role] ?? $user?->role }}
                    · {{ $setting->commune }}, {{ $setting->province }}
                </span>
                <span>{{ now()->format('d/m/Y H:i') }}</span>
            </div>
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
    window.tthtcdInitEditor = function (selector, opts) {
        tinymce.init(Object.assign({
            selector: selector || 'textarea.rich-editor',
            height: 420,
            menubar: 'file edit view insert format tools table help',
            plugins: 'lists link image table code autoresize wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image table | removeformat code',
            branding: false,
            promotion: false,
            language: 'vi',
            language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@23/langs6/vi.js',
            content_style: 'body{font-family:"Be Vietnam Pro",system-ui,sans-serif;font-size:15px;line-height:1.65}',
            relative_urls: false,
        }, opts || {}));
    };
    window.tthtcdInitSelect2 = function (selector) {
        // Chỉ target <select> — class .select2 trên container của Select2 cũng khớp nếu dùng '.select2'
        $(selector || 'select.select2').each(function () {
            var $el = $(this);
            if (!$el.is('select') || $el.hasClass('select2-hidden-accessible')) return;
            var multiple = !!$el.prop('multiple');
            var allowClear = $el.data('allow-clear');
            if (allowClear === undefined) {
                allowClear = !multiple;
            } else {
                allowClear = allowClear === true || allowClear === 1 || allowClear === '1' || allowClear === 'true';
            }
            $el.select2({
                theme: 'bootstrap4',
                width: '100%',
                allowClear: allowClear,
                closeOnSelect: !multiple,
                placeholder: $el.data('placeholder') || (multiple ? 'Chọn…' : ''),
            });
        });
    };
    $(function () {
        tthtcdInitSelect2();
        $('table.table-data tbody').on('click', 'tr', function () {
            $(this).addClass('selected').siblings().removeClass('selected');
        });
        var shell = document.getElementById('adminShell');
        var backdrop = document.getElementById('adminBackdrop');
        var toggle = document.getElementById('adminMenuToggle');
        function openMenu() {
            shell.classList.add('is-sidebar-open');
            backdrop.hidden = false;
        }
        function closeMenu() {
            shell.classList.remove('is-sidebar-open');
            backdrop.hidden = true;
        }
        toggle && toggle.addEventListener('click', function () {
            shell.classList.contains('is-sidebar-open') ? closeMenu() : openMenu();
        });
        backdrop && backdrop.addEventListener('click', closeMenu);
    });
</script>
@stack('scripts')
</body>
</html>
