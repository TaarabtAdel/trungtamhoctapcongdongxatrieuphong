@php
  $img = $post->image ? (str_starts_with($post->image, 'http') ? $post->image : asset('storage/'.$post->image)) : asset('images/hero.jpg');
@endphp
<a href="{{ $post->publicUrl() }}" class="post-card-h">
  <img class="post-card-h__img"
       src="{{ $img }}"
       alt="{{ $post->title }}"
       title="{{ $post->title }}"
       width="320" height="200"
       loading="lazy"
       decoding="async">
  <div>
    <div class="post-card-h__meta">{{ $post->categoryLabel() }} · {{ $post->published_date?->format('d/m/Y') }}</div>
    <div class="post-card-h__title line-clamp-2">{{ $post->title }}</div>
  </div>
</a>
