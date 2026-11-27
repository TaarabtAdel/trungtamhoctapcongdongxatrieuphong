@php
  $parts = [];
  if (! empty($date)) {
      $d = $date instanceof \Carbon\CarbonInterface
        ? $date
        : \Illuminate\Support\Carbon::parse($date);
      $parts[] = [
          'icon' => 'calendar',
          'label' => $dateLabel ?? 'Ngày đăng',
          'value' => $d->format('d/m/Y'),
      ];
  }
  if (! empty($author)) {
      $parts[] = [
          'icon' => 'user',
          'label' => $authorLabel ?? 'Tác giả',
          'value' => $author,
      ];
  }
  if (! empty($category)) {
      $parts[] = [
          'icon' => 'tag',
          'label' => $categoryLabel ?? 'Chuyên mục',
          'value' => $category,
      ];
  }
  if (isset($views) && $views !== null && $views !== '') {
      $parts[] = [
          'icon' => 'eye',
          'label' => 'Lượt xem',
          'value' => number_format((int) $views, 0, ',', '.'),
      ];
  }
  if (! empty($extra) && is_array($extra)) {
      foreach ($extra as $row) {
          if (! empty($row['value'])) {
              $parts[] = $row;
          }
      }
  }
@endphp
@if(count($parts))
  <ul class="entry-meta" aria-label="Thông tin bài">
    @foreach($parts as $part)
      <li>
        @if(($part['icon'] ?? '') === 'calendar')
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        @elseif(($part['icon'] ?? '') === 'user')
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        @elseif(($part['icon'] ?? '') === 'tag')
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
        @else
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        @endif
        <span>
          <span class="entry-meta__label">{{ $part['label'] }}</span>
          <strong>{{ $part['value'] }}</strong>
        </span>
      </li>
    @endforeach
  </ul>
@endif
