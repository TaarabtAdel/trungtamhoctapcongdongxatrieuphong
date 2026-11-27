@php
  $siteKey = \App\Support\Recaptcha::siteKey($setting ?? null);
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1f4e79">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.favicon')
    <title>Đăng ký tài khoản — {{ $setting->short_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @if($siteKey)
      <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
</head>
<body class="login-page">
    <div class="login-card" style="max-width:28rem">
        <div class="login-card__head">
            <div class="login-card__tabs" role="tablist" aria-label="Chế độ">
                <a class="login-card__tab" href="{{ route('login') }}">Đăng Nhập</a>
                <a class="login-card__tab is-active" href="{{ route('register.account') }}" aria-current="page">Đăng Ký</a>
            </div>
            <div class="login-card__kicker">Học tập · Giảng dạy · Quản trị</div>
            <h1 class="login-card__title">Đăng ký tài khoản</h1>
            <p class="login-card__sub">Tạo tài khoản để học các khóa online và lưu tiến độ</p>
        </div>
        <div class="login-card__body">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 pl-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form method="post" action="{{ route('register.account.store') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Họ tên <span class="text-danger">*</span></label>
                    <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="email" placeholder="email@example.com">
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại <span class="text-danger">*</span></label>
                    <input id="phone" type="tel" name="phone" class="form-control" value="{{ old('phone') }}" required autocomplete="tel" placeholder="09…">
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="gender">Giới tính</label>
                        <select id="gender" name="gender" class="form-control">
                            <option value="Nam" @selected(old('gender', 'Nam') === 'Nam')>Nam</option>
                            <option value="Nữ" @selected(old('gender') === 'Nữ')>Nữ</option>
                        </select>
                    </div>
                    <div class="form-group col-6">
                        <label for="birth_year">Năm sinh</label>
                        <input id="birth_year" type="number" name="birth_year" class="form-control" value="{{ old('birth_year') }}" min="1940" max="{{ date('Y') }}" placeholder="vd. 1990">
                    </div>
                </div>
                <div class="form-group">
                    <label for="village">Địa chỉ</label>
                    <input id="village" type="text" name="village" class="form-control" value="{{ old('village') }}" autocomplete="street-address" placeholder="Thôn / tổ dân phố…">
                </div>
                <div class="form-group">
                    <label for="password">Mật khẩu <span class="text-danger">*</span></label>
                    <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Tối thiểu 8 ký tự">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
                @if($siteKey)
                  <div class="form-group">
                    <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
                  </div>
                @endif
                <button class="btn btn-login" type="submit">Tạo tài khoản</button>
            </form>
            <div class="login-card__foot">
                <a href="{{ route('home') }}">← Về trang chủ website</a>
            </div>
        </div>
    </div>
</body>
</html>
