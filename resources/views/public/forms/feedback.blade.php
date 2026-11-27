@extends('public.layouts.site')
@section('title', 'Phản ánh – góp ý')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Phản hồi',
  'title' => 'Phản ánh – góp ý',
  'description' => 'Góp ý, đăng ký làm báo cáo viên hoặc cộng tác viên.',
  'crumbs' => [['label' => 'Góp ý']],
])
<div class="container-site page-body">
  <form method="post" action="{{ route('feedback.store') }}" class="form-card">
    @csrf
    <div class="field">
      <label>Loại</label>
      <select class="select" name="kind">
        @foreach([
          'phan-anh' => 'Phản ánh',
          'gop-y' => 'Góp ý',
          'bao-cao-vien' => 'Đăng ký báo cáo viên',
          'cong-tac-vien' => 'Đăng ký cộng tác viên',
        ] as $k => $label)
          <option value="{{ $k }}">{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="grid-2">
      <div class="field">
        <label>Họ tên <span class="req">*</span></label>
        <input class="input" name="full_name" required value="{{ old('full_name') }}" autocomplete="name">
      </div>
      <div class="field">
        <label>Điện thoại</label>
        <input class="input" name="phone" value="{{ old('phone') }}" autocomplete="tel">
      </div>
    </div>
    <div class="field">
      <label>Email nhận kết quả</label>
      <input class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Không bắt buộc — điền để nhận email trả lời">
      <p class="text-muted" style="font-size:.8125rem;margin:.35rem 0 0">Nếu có email, Trung tâm sẽ gửi nội dung trả lời về hộp thư này.</p>
    </div>
    <div class="field">
      <label>Tiêu đề <span class="req">*</span></label>
      <input class="input" name="title" required value="{{ old('title') }}">
    </div>
    <div class="field">
      <label>Nội dung <span class="req">*</span></label>
      <textarea class="textarea" name="content" rows="5" required maxlength="5000">{{ old('content') }}</textarea>
    </div>
    @include('public.partials.recaptcha')
    <button class="btn btn-gold btn-md" type="submit">Gửi</button>
  </form>
</div>
@endsection
