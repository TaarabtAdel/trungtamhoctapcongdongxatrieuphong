<x-mail::message>
# {{ $created ? 'Tài khoản đã được tạo' : 'Mật khẩu đã được cập nhật' }}

Xin chào **{{ $user->name }}**,

@if ($created)
Tài khoản đăng nhập cổng {{ $user->role === 'teacher' ? 'giáo viên' : 'học viên' }} tại **{{ $setting->center_name }}** đã sẵn sàng.
@else
Mật khẩu tài khoản của bạn tại **{{ $setting->center_name }}** vừa được cập nhật bởi quản trị.
@endif

**Email đăng nhập:** {{ $user->email }}
@if ($user->phone)
**Hoặc số điện thoại:** {{ $user->phone }}
@endif
@if ($plainPassword)
**Mật khẩu:** {{ $plainPassword }}
@endif

<x-mail::button :url="$loginUrl">
Đăng nhập
</x-mail::button>

Vui lòng đổi mật khẩu sau khi đăng nhập lần đầu (nếu cần).

Trân trọng,<br>
{{ $setting->center_name }}
</x-mail::message>
