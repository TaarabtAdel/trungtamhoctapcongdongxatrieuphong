@php
  /** @var string $title */
  $title = $title ?? '';
  $meta = $meta ?? null;
  $editRoute = $editRoute ?? null;
  $editParams = $editParams ?? ($item ?? null);
  $trashed = $trashed ?? request()->boolean('trashed');
  $titleHref = (! $trashed && $editRoute && $editParams)
    ? route($editRoute, $editParams)
    : null;
@endphp
<div class="list-primary">
  @if($titleHref)
    <a class="row-title" href="{{ $titleHref }}">{{ $title }}</a>
  @else
    <span class="row-title">{{ $title }}</span>
  @endif
  @if(filled($meta))
    <div class="row-meta">{!! $meta !!}</div>
  @endif
  @include('admin.partials.row-actions', array_merge(
    compact('item', 'trashed', 'editRoute', 'editParams'),
    [
      'destroyRoute' => $destroyRoute ?? null,
      'destroyParams' => $destroyParams ?? ($item ?? null),
      'restoreRoute' => $restoreRoute ?? null,
      'forceRoute' => $forceRoute ?? null,
      'viewUrl' => $viewUrl ?? null,
      'extra' => $extra ?? '',
      'mode' => $mode ?? 'wp',
    ]
  ))
</div>
