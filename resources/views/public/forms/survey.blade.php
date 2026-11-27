@extends('public.layouts.site')
@section('title', 'Khảo sát nhu cầu')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Khảo sát',
  'title' => 'Khảo sát nhu cầu học tập',
  'description' => '2 phút để Trung tâm biết bạn muốn học gì.',
  'crumbs' => [['label' => 'Khảo sát']],
])
<div class="container-site page-body">
  <form method="post" action="{{ route('survey.store') }}" class="form-card">
    @csrf
    <div class="field">
      <label>Nhóm tuổi</label>
      <input class="input" name="age_group" placeholder="18-30 / 31-45 / …" value="{{ old('age_group') }}">
    </div>
    <div class="field">
      <label>Chủ đề quan tâm</label>
      @foreach(['Kỹ năng số','Nông nghiệp','Pháp luật','Sức khỏe','Ngoại ngữ'] as $t)
        <label style="display:flex;align-items:center;gap:.5rem;font-weight:500;margin:.4rem 0">
          <input type="checkbox" name="topics[]" value="{{ $t }}"> {{ $t }}
        </label>
      @endforeach
    </div>
    <div class="field">
      <label>Khung giờ</label>
      @foreach(['Sáng','Chiều','Tối','Cuối tuần'] as $t)
        <label style="display:flex;align-items:center;gap:.5rem;font-weight:500;margin:.4rem 0">
          <input type="checkbox" name="time_slots[]" value="{{ $t }}"> {{ $t }}
        </label>
      @endforeach
    </div>
    <div class="field">
      <label>Hình thức</label>
      <select class="select" name="mode">
        @foreach(['truc-tuyen' => 'Trực tuyến', 'truc-tiep' => 'Trực tiếp', 'ket-hop' => 'Kết hợp'] as $m => $label)
          <option value="{{ $m }}">{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="field">
      <label>Góp ý thêm</label>
      <textarea class="textarea" name="suggestion" rows="3" maxlength="2000">{{ old('suggestion') }}</textarea>
    </div>
    @include('public.partials.recaptcha')
    <button class="btn btn-primary btn-md" type="submit">Gửi khảo sát</button>
  </form>
</div>
@endsection
