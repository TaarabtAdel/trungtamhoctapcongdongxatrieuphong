@extends('public.layouts.site')
@section('title', 'Kế hoạch – chương trình học tập')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Chương trình',
  'title' => 'Kế hoạch – chương trình học tập',
  'description' => 'Định hướng hoạt động năm và các nhóm chương trình ưu tiên của Trung tâm.',
  'crumbs' => [
    ['label' => 'Giới thiệu', 'href' => route('about')],
    ['label' => 'Kế hoạch học tập'],
  ],
])
<div class="container-site page-body">
  <div class="content-prose" style="margin:0 auto">
    @if($setting->plan_html)
      @safeHtml($setting->plan_html)
    @else
      <p>Trung tâm xây dựng kế hoạch học tập cộng đồng theo năm, gắn với nhu cầu thực tế của người dân {{ $setting->unitTitle() }}.</p>
      <div class="grid-2 mt-4">
        @foreach([
          ['Kỹ năng số', 'VNeID, dịch vụ công trực tuyến, an toàn thông tin cơ bản'],
          ['Nông nghiệp', 'Canh tác hữu cơ, khuyến nông, liên kết tiêu thụ'],
          ['Pháp luật', 'Phổ biến pháp luật, thủ tục hành chính'],
          ['Sức khỏe', 'Chăm sóc sức khỏe gia đình, dinh dưỡng'],
        ] as [$t, $d])
          <div class="card-soft" style="padding:1.25rem">
            <h3 style="font-size:1.1rem;color:var(--forest-900)">{{ $t }}</h3>
            <p class="text-muted mt-2" style="font-size:.9rem">{{ $d }}</p>
          </div>
        @endforeach
      </div>
    @endif
    <div class="mt-4">
      <a class="btn btn-primary btn-md" href="{{ route('courses.index') }}">Xem khóa học đang mở</a>
    </div>
  </div>
</div>
@endsection
