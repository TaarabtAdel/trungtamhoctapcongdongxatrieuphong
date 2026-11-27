@php $size = $size ?? 42; @endphp
<svg viewBox="0 0 64 64" width="{{ $size }}" height="{{ $size }}" aria-hidden="true">
  <circle cx="32" cy="32" r="30" fill="#153f2a"/>
  <circle cx="32" cy="32" r="25.5" fill="none" stroke="#e8b23f" stroke-width="1" stroke-dasharray="1.5 2.5" opacity="0.8"/>
  <g stroke="#e8b23f" stroke-width="1.6" fill="none" stroke-linecap="round">
    <path d="M17 44 C 14 34, 15 24, 22 15"/><path d="M47 44 C 50 34, 49 24, 42 15"/>
  </g>
  <g fill="#e8b23f">
    <ellipse cx="15.6" cy="36" rx="1.6" ry="3" transform="rotate(-30 15.6 36)"/>
    <ellipse cx="17.2" cy="30" rx="1.6" ry="3" transform="rotate(-30 17.2 30)"/>
    <ellipse cx="48.4" cy="36" rx="1.6" ry="3" transform="rotate(30 48.4 36)"/>
    <ellipse cx="46.8" cy="30" rx="1.6" ry="3" transform="rotate(30 46.8 30)"/>
  </g>
  <circle cx="32" cy="22" r="5" fill="#e8b23f"/>
  <path d="M20 31 Q 26 28.5 32 31 L 32 42 Q 26 39.5 20 42 Z" fill="#fbf8f1" stroke="#e8b23f" stroke-width="1.4" stroke-linejoin="round"/>
  <path d="M44 31 Q 38 28.5 32 31 L 32 42 Q 38 39.5 44 42 Z" fill="#fbf8f1" stroke="#e8b23f" stroke-width="1.4" stroke-linejoin="round"/>
  <g stroke="#7fb391" stroke-width="1.6" fill="none" stroke-linecap="round">
    <path d="M21 47 Q 26.5 44.5 32 47 T 43 47"/><path d="M24 51 Q 28 49 32 51 T 40 51"/>
  </g>
</svg>
