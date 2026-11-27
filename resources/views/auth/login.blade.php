<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f4e79">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicon')
    <title>Đăng nhập — {{ $setting->short_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-card__head">
            <div class="login-card__tabs" role="tablist" aria-label="Chế độ">
                <a class="login-card__tab is-active" href="{{ route('login') }}" aria-current="page">Đăng Nhập</a>
                <a class="login-card__tab" href="{{ route('register.account') }}">Đăng Ký</a>
            </div>
            <div class="login-card__kicker">Học tập · Giảng dạy · Quản trị</div>
            <h1 class="login-card__title">{{ $setting->short_name }}</h1>
            <p class="login-card__sub">Đăng nhập cổng học viên, giáo viên hoặc quản trị</p>
        </div>
        <div class="login-card__body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="login">Email hoặc số điện thoại</label>
                    <input id="login" type="text" name="login" class="form-control" value="{{ old('login') }}" required autofocus autocomplete="username" placeholder="email@… hoặc 09…">
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu</label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
                </div>
                <div class="form-check mb-2">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember" value="1">
                    <label class="form-check-label" for="remember">Ghi nhớ đăng nhập trên thiết bị này</label>
                </div>
                <div class="mb-3 text-right">
                    <a href="{{ route('password.request') }}" class="small">Quên mật khẩu?</a>
                </div>
                <button class="btn btn-login" type="submit">Đăng nhập</button>
            </form>
            <div class="login-card__foot">
                <a href="{{ route('home') }}">← Về trang chủ website</a>
            </div>
        </div>
    </div>
</body>
</html>
