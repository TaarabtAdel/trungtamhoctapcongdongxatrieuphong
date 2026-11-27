@extends('public.layouts.site')
@section('title', 'Giới thiệu')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Về chúng tôi',
  'title' => 'Giới thiệu Trung tâm',
  'description' => $setting->center_name.' thuộc '.$setting->agency.', tỉnh '.$setting->province.'.',
  'crumbs' => [['label' => 'Giới thiệu']],
])
<div class="container-site page-body">
  <div class="content-prose" style="margin:0 auto">
    @php $aboutHtml = \App\Models\Page::htmlOf('about') ?: $setting->about_html; @endphp
    @if($aboutHtml)
      @safeHtml($aboutHtml)
    @else
      <p style="font-size:1.05rem">{{ $setting->seo_description ?: $setting->hero_subtitle }}</p>
      <p class="mt-4">Trung tâm tổ chức các chương trình học tập cộng đồng: kỹ năng số, nông nghiệp, pháp luật, sức khỏe, khuyến học và tìm hiểu lịch sử địa phương.</p>
      <p class="mt-4">Mục tiêu là xây dựng xã hội học tập, góp phần nâng cao dân trí, đào tạo nguồn nhân lực tại chỗ và lan tỏa tinh thần học tập suốt đời trong từng gia đình, {{ mb_strtolower($setting->localityLabel()) }}.</p>
    @endif
    <div class="mt-4" style="display:flex;flex-wrap:wrap;gap:.75rem">
      <a class="btn btn-primary btn-md" href="{{ route('staff.public') }}">Tổ chức – nhân sự</a>
      <a class="btn btn-outline btn-md" href="{{ route('plan') }}">Kế hoạch học tập</a>
    </div>
  </div>
</div>
@endsection
