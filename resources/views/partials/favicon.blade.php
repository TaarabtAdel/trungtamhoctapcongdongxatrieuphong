@php
  $favicon = $setting->faviconUrl();
  $logo = $setting->logoUrl();
  $touch = $setting->appleTouchIconUrl();
@endphp
@if($favicon)
  @php $favExt = strtolower(pathinfo(parse_url($favicon, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION)); @endphp
  <link rel="icon" href="{{ $favicon }}" @if($favExt === 'svg') type="image/svg+xml" @elseif($favExt === 'png') type="image/png" @elseif($favExt === 'ico') type="image/x-icon" @endif>
  @if($touch)
  <link rel="apple-touch-icon" href="{{ $touch }}">
  @endif
@elseif($logo)
  <link rel="icon" href="{{ $logo }}" type="image/png">
  <link rel="apple-touch-icon" href="{{ $logo }}">
@endif
