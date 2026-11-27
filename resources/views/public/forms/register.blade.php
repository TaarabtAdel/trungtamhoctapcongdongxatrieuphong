@extends('public.layouts.site')
@section('title', 'Đăng ký học')
@section('inline_flash')
@endsection
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Đăng ký',
  'title' => 'Khảo sát – đăng ký học',
  'description' => 'Gửi nhu cầu học tập để Trung tâm sắp xếp lớp phù hợp.',
  'crumbs' => [['label' => 'Đăng ký học']],
])
<div class="container-site page-body">
  @if(session('success'))
    <div class="alert-ok" role="status">{{ session('success') }}</div>
  @endif
  <form method="post" action="{{ route('register.store') }}" class="form-card">
    @csrf
    @if($errors->any())
      <div class="alert-err">{{ $errors->first() }}</div>
    @endif
    <div class="field">
      <label>Họ tên <span class="req">*</span></label>
      <input class="input" name="full_name" required value="{{ old('full_name') }}" autocomplete="name">
    </div>
    <div class="grid-2">
      <div class="field">
        <label>Điện thoại <span class="req">*</span></label>
        <input class="input" name="phone" required value="{{ old('phone') }}" autocomplete="tel">
      </div>
      <div class="field">
        <label>Năm sinh</label>
        <input class="input" type="number" name="birth_year" value="{{ old('birth_year') }}">
      </div>
    </div>
    <div class="field">
      <label>Email nhận kết quả</label>
      <input class="input" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Không bắt buộc — điền để nhận thông báo xếp lớp">
      <p class="text-muted" style="font-size:.8125rem;margin:.35rem 0 0">Nếu có email, Trung tâm sẽ gửi thông báo khi duyệt / xếp lớp.</p>
    </div>
    <div class="field">
      <label>Địa chỉ</label>
      <input class="input" name="village" value="{{ old('village') }}" placeholder="Số nhà, đường, thôn / tổ dân phố…">
    </div>
    <div class="field">
      <label>Khóa học mong muốn</label>
      <select class="select" name="course_id">
        <option value="">—</option>
        @foreach($courses as $c)
          <option value="{{ $c->id }}" @selected(old('course_id', request('course_id')) == $c->id)>{{ $c->title }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label>Chủ đề</label>
      <input class="input" name="topic" value="{{ old('topic') }}">
    </div>
    <div class="grid-2">
      <div class="field">
        <label>Hình thức</label>
        <select class="select" name="preferred_mode">
          @foreach(['truc-tuyen' => 'Trực tuyến', 'truc-tiep' => 'Trực tiếp', 'ket-hop' => 'Kết hợp'] as $m => $label)
            <option value="{{ $m }}" @selected(old('preferred_mode') === $m)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>Thời gian phù hợp</label>
        <input class="input" name="preferred_time" value="{{ old('preferred_time') }}">
      </div>
    </div>
    <div class="field">
      <label>Ghi chú</label>
      <textarea class="textarea" name="note" rows="3" maxlength="2000">{{ old('note') }}</textarea>
    </div>
    @include('public.partials.recaptcha')
    <button class="btn btn-gold btn-md" type="submit">Gửi đăng ký</button>
  </form>
</div>
@endsection
