<div class="page-toolbar">
  <div>
    <h1 class="page-toolbar__title">{{ $title }}</h1>
    @if(!empty($subtitle))
      <p class="page-toolbar__sub">{{ $subtitle }}</p>
    @endif
  </div>
  @if(!empty($actions))
    <div class="page-toolbar__actions">{!! $actions !!}</div>
  @endif
</div>
