@props([
    'title' => '',
    'flush' => false,
    'publish' => false,
])
<div {{ $attributes->class(['wp-metabox', 'wp-metabox--publish' => $publish]) }}>
  <div class="wp-metabox__head">
    <span>{{ $title }}</span>
    {{ $head ?? '' }}
  </div>
  <div @class(['wp-metabox__body', 'wp-metabox__body--flush' => $flush])>
    {{ $slot }}
  </div>
</div>
