<section class="page-hero">
  <div class="page-hero__grain paper-grain"></div>
  @include('public.partials.rice-stalks', ['class' => 'page-hero__stalks'])
  <div class="container-site page-hero__inner">
    <nav class="page-hero__crumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Trang chủ</a>
      @foreach($crumbs ?? [] as $crumb)
        <span aria-hidden="true">›</span>
        @if(!empty($crumb['href']))
          <a href="{{ $crumb['href'] }}">{{ $crumb['label'] }}</a>
        @else
          <span>{{ $crumb['label'] }}</span>
        @endif
      @endforeach
    </nav>
    <span class="eyebrow eyebrow-light">{{ $eyebrow }}</span>
    <h1 class="page-hero__title">{{ $title }}</h1>
    @if(!empty($description))
      <p class="page-hero__desc">{{ $description }}</p>
    @endif
    @isset($slot)
      <div class="mt-4">{{ $slot }}</div>
    @endisset
  </div>
</section>
