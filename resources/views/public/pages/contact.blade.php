@extends('public.layouts.site')
@section('title', 'Liên hệ')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Kết nối',
  'title' => 'Liên hệ',
  'description' => 'Địa chỉ, điện thoại và kênh liên hệ với Trung tâm.',
  'crumbs' => [['label' => 'Liên hệ']],
])
<div class="container-site page-body">
  <div class="contact-layout">
    <div class="card-soft contact-info" style="padding:1.5rem">
      <h2 style="font-size:1.15rem;color:var(--forest-900)">Thông tin liên hệ</h2>
      <ul class="space-y-2" style="margin-top:1rem;font-size:.95rem;line-height:1.55">
        <li><strong>Địa chỉ:</strong> {{ $setting->address }}</li>
        <li><strong>Email:</strong> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
      </ul>
      <div class="mt-4" style="display:flex;flex-wrap:wrap;gap:.5rem">
        <a class="btn btn-gold btn-md" href="{{ route('register.form') }}">Đăng ký học</a>
        <a class="btn btn-outline btn-md" href="{{ route('feedback.form') }}">Góp ý</a>
      </div>
    </div>

    <div class="card-soft contact-map-card">
      <div class="contact-map" role="region" aria-label="Bản đồ vị trí Trung tâm">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3511.687571060139!2d107.15916391031371!3d16.772724983946848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3140e4e8954ad20d%3A0x8431c6ebdd5c96e0!2zMTY4IEzDqiBEdeG6qW4sIFRyaeG7h3UgUGhvbmcsIFF14bqjbmcgVHLhu4ssIFZpZXRuYW0!5e1!3m2!1sen!2s!4v1795155925295!5m2!1sen!2s"
          title="Bản đồ 168 Lê Duẩn, Xã Triệu Phong"
          allowfullscreen
          loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
      <p class="contact-map__caption">{{ $setting->address }}</p>
    </div>
  </div>

  <div class="card-soft" style="padding:1.5rem;margin-top:1.25rem">
    <h2 style="font-size:1.15rem;color:var(--forest-900)">Đầu mối liên hệ</h2>
    <ul class="space-y-2" style="margin-top:1rem;font-size:.95rem;line-height:1.55">
      <li>
        <strong>Quản lý trang web:</strong> Bà Nguyễn Thị Huế (Chuyên viên VHXH)<br>
        Điện thoại: <a href="tel:0123456789">0123456789</a>
      </li>
      <li>
        <strong>Quản lý nội dung:</strong> Bà Nguyễn Thị Thủy (Chuyên viên VHXH)<br>
        Điện thoại: <a href="tel:0123456789">0123456789</a>
      </li>
    </ul>
  </div>
</div>
@endsection
