<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f4e79">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicon')
    <title>Đặt lại mật khẩu — {{ $setting->short_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-card__head">
            <div class="login-card__kicker">Khôi phục tài khoản</div>
            <h1 class="login-card__title">Đặt lại mật khẩu</h1>
            <p class="login-card__sub">Nhập mật khẩu mới cho tài khoản của bạn</p>
        </div>
        <div class="login-card__body">
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required autofocus autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu mới</label>
                    <input id="password" type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Xác nhận mật khẩu</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <button class="btn btn-login" type="submit">Lưu mật khẩu mới</button>
            </form>
            <div class="login-card__foot">
                <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
            </div>
        </div>
    </div>
</body>
</html>
