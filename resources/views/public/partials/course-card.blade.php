@php
  $cover = $course->cover
    ? (str_starts_with($course->cover, 'http') ? $course->cover : asset('storage/'.$course->cover))
    : null;
  $modeLabels = ['truc-tuyen' => 'Trực tuyến', 'truc-tiep' => 'Trực tiếp', 'ket-hop' => 'Kết hợp'];
@endphp
<a href="{{ route('courses.show', $course) }}" class="card-soft">
  <div class="course-card__cover paper-grain">
    @if($cover)
      <img src="{{ $cover }}"
           alt="{{ $course->title }}"
           title="{{ $course->title }}"
           width="640" height="360"
           loading="lazy"
           decoding="async">
    @endif
    @if($course->isExternal())
      <span class="course-card__badge">Nguồn ngoài</span>
    @endif
  </div>
  <div class="course-card__body">
    <div class="course-card__title">{{ $course->title }}</div>
    <div class="course-card__meta">
      {{ collect([
        $course->subject,
        $course->level,
        $modeLabels[$course->mode] ?? $course->mode,
        $course->teacher?->name,
      ])->filter()->implode(' · ') }}
    </div>
  </div>
</a>
