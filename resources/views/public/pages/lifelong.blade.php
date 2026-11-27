@extends('public.layouts.site')
@section('title', 'Học tập suốt đời')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Xã hội học tập · QĐ 387/QĐ-TTg',
  'title' => 'Học tập suốt đời',
  'description' => 'Năm mô hình: Gia đình · Dòng họ · Cộng đồng · Đơn vị · Công dân học tập.',
  'crumbs' => [['label' => 'Học tập suốt đời']],
])

<div class="container-site page-body">
  @php $lifelongHtml = \App\Models\Page::htmlOf('lifelong') ?: $setting->lifelong_html; @endphp
  @if($lifelongHtml)
    <div class="content-prose" style="margin:0 auto 2.5rem">@safeHtml($lifelongHtml)</div>
  @endif

  <div class="lifelong-page-intro card-soft" style="padding:1.5rem 1.75rem;margin-bottom:2rem">
    <p style="margin:0;font-size:1.05rem;line-height:1.7;color:var(--ink)">{{ $intro }}</p>
    <p class="text-muted" style="margin:1rem 0 0;font-size:.9rem;line-height:1.65">{{ $roleBlurb }}</p>
  </div>

  <div class="lifelong-page-models">
    @foreach($models as $m)
      <article class="lifelong-model card-soft" id="mo-hinh-{{ $m['code'] }}">
        <div class="lifelong-model__head">
          <span class="lifelong-model__code">{{ $m['code'] }}</span>
          <div>
            <h2 class="lifelong-model__title">{{ $m['title'] }}</h2>
            <p class="lifelong-model__blurb">{{ $m['blurb'] }}</p>
          </div>
        </div>
        <ul class="lifelong-model__points">
          @foreach($m['points'] as $p)
            <li>{{ $p }}</li>
          @endforeach
        </ul>
        <p class="lifelong-model__goal">{{ $m['goal_2025'] }}</p>
      </article>
    @endforeach
  </div>

  <div class="lifelong-page-actions" style="margin-top:2.5rem">
    <div class="card-soft" style="padding:1.5rem;background:var(--forest-50, #f3f7f4)">
      <h2 style="font-size:1.2rem;color:var(--forest-900);margin:0 0 .5rem">Trung tâm đồng hành cùng bạn</h2>
      <p class="text-muted" style="margin:0 0 1rem;font-size:.9rem;line-height:1.6">
        Đăng ký lớp học, tham gia khảo sát nhu cầu, hoặc xem gương học tập tiêu biểu trên địa bàn {{ $setting->commune }}.
      </p>
      <div style="display:flex;flex-wrap:wrap;gap:.75rem">
        <a class="btn btn-gold btn-md" href="{{ route('register.form') }}">Đăng ký học</a>
        <a class="btn btn-primary btn-md" href="{{ route('exemplary.public') }}">Gương học tập</a>
        <a class="btn btn-light btn-md" href="{{ route('courses.index') }}">Khóa học đang mở</a>
      </div>
    </div>
  </div>

  @if(isset($exemplary) && $exemplary->isNotEmpty())
    <div style="margin-top:2.5rem">
      @include('public.partials.section-heading', [
        'eyebrow' => 'Lan tỏa',
        'title' => 'Gương học tập gần đây',
        'actionHref' => route('exemplary.public'),
        'actionLabel' => 'Tất cả gương',
      ])
      <div class="grid-3" style="display:grid;gap:1.25rem">
        @foreach($exemplary as $item)
          <a class="card-soft" style="padding:1.25rem;display:block" href="{{ route('exemplary.show', $item) }}">
            <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--clay-500)">{{ $item->category }}</div>
            <div style="font-family:var(--font-sans);font-size:1.15rem;font-weight:700;color:var(--forest-900);margin-top:.35rem">{{ $item->name }}</div>
            <p class="text-muted line-clamp-3" style="font-size:.875rem;margin-top:.5rem">{{ $item->headline ?: strip_tags($item->story) }}</p>
          </a>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
