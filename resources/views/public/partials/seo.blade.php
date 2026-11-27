@php
  /** @var \App\Support\SeoDocument $seo */
  $seo = $seo ?? \App\Support\SeoBuilder::fromViewData([], $setting);
  $pageTitle = trim($__env->yieldContent('title'));
  if ($pageTitle === '') {
      $pageTitle = $seo->title;
  }
  $isHomeTitle = in_array($pageTitle, [$setting->center_name, $setting->short_name], true);
  $documentTitle = $isHomeTitle
      ? ($setting->center_name ?: $setting->short_name)
      : ($pageTitle.' — '.$setting->short_name);
  $desc = $seo->description ?: ($setting->seo_description ?: $setting->center_name);
  $image = $seo->image;
  if ($image && ! str_starts_with($image, 'http://') && ! str_starts_with($image, 'https://')) {
      $image = url($image);
  }
  $canonical = $seo->canonical ?: url()->current();
  $favicon = $setting->faviconUrl();
  $theme = '#9e1519';
@endphp
<title>{{ $documentTitle }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canonical }}">
@if($seo->noindex)
<meta name="robots" content="noindex, nofollow">
@else
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
@endif
<meta name="author" content="{{ $seo->author ?: $setting->center_name }}">
<meta name="theme-color" content="{{ $theme }}">
<meta name="application-name" content="{{ $setting->short_name }}">
<meta name="apple-mobile-web-app-title" content="{{ $setting->short_name }}">

@if($favicon)
  @php $favExt = strtolower(pathinfo(parse_url($favicon, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)); @endphp
  <link rel="icon" href="{{ $favicon }}" @if($favExt === 'svg') type="image/svg+xml" @elseif($favExt === 'png') type="image/png" @elseif($favExt === 'ico') type="image/x-icon" @endif>
  <link rel="apple-touch-icon" href="{{ $setting->appleTouchIconUrl() ?: $favicon }}">
@elseif($setting->logoUrl())
  <link rel="icon" href="{{ $setting->logoUrl() }}" type="image/png">
  <link rel="apple-touch-icon" href="{{ $setting->logoUrl() }}">
@endif

<meta property="og:locale" content="vi_VN">
<meta property="og:type" content="{{ $seo->ogType }}">
<meta property="og:site_name" content="{{ $setting->center_name }}">
<meta property="og:title" content="{{ $documentTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
@if($image)
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:alt" content="{{ $seo->imageAlt ?: $pageTitle }}">
@if($seo->imageWidth)
<meta property="og:image:width" content="{{ $seo->imageWidth }}">
@endif
@if($seo->imageHeight)
<meta property="og:image:height" content="{{ $seo->imageHeight }}">
@endif
<meta property="og:image:type" content="image/jpeg">
@endif
@if($seo->publishedTime)
<meta property="article:published_time" content="{{ $seo->publishedTime }}">
@endif
@if($seo->modifiedTime)
<meta property="article:modified_time" content="{{ $seo->modifiedTime }}">
@endif

<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $documentTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
@if($image)
<meta name="twitter:image" content="{{ $image }}">
<meta name="twitter:image:alt" content="{{ $seo->imageAlt ?: $pageTitle }}">
@endif

@php
  $graph = array_values(array_filter($seo->jsonLd));
  $payload = [
      '@context' => 'https://schema.org',
      '@graph' => $graph,
  ];
@endphp
@if($graph !== [])
<script type="application/ld+json">{!! json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endif
