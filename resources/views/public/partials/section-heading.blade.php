@php
  $light = $light ?? false;
@endphp
<div class="section-heading">
  <div>
    @if(!empty($eyebrow))
      <span class="eyebrow {{ $light ? 'eyebrow-light' : '' }}">{{ $eyebrow }}</span>
    @endif
    <h2 class="section-heading__title {{ $light ? 'is-light' : '' }}">{{ $title }}</h2>
    @if(!empty($description))
      <p class="section-heading__desc {{ $light ? 'is-light' : '' }}">{{ $description }}</p>
    @endif
  </div>
  @if(!empty($actionHref))
    <a class="more-link {{ $light ? 'is-light' : '' }}" href="{{ $actionHref }}">{{ $actionLabel ?? 'Xem thêm' }} →</a>
  @endif
</div>
