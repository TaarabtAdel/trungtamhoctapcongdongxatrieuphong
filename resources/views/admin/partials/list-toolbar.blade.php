@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $q = $q ?? request('q');
  $placeholder = $placeholder ?? 'Tìm kiếm…';
  $indexRoute = $indexRoute ?? null;
  $extraQuery = $extraQuery ?? [];
  $createRoute = $createRoute ?? null;
  $createParams = $createParams ?? [];
  $createLabel = $createLabel ?? '+ Thêm mới';
  $total = $total ?? null;
  $trashCount = $trashCount ?? null;
  $baseParams = array_merge($extraQuery, array_filter([
      'q' => ($q !== null && $q !== '') ? $q : null,
  ]));
@endphp
<div class="admin-list-toolbar">
  <div class="admin-list-toolbar__left">
    @if($indexRoute)
      <div class="admin-list-tabs">
        <a class="admin-list-tabs__item {{ ! $trashed ? 'is-active' : '' }}"
           href="{{ route($indexRoute, $baseParams) }}">Đang dùng</a>
        <a class="admin-list-tabs__item {{ $trashed ? 'is-active' : '' }}"
           href="{{ route($indexRoute, array_merge($baseParams, ['trashed' => 1])) }}">
          Thùng rác
          @if($trashCount !== null)
            <span class="badge badge-light">{{ $trashCount }}</span>
          @endif
        </a>
      </div>
    @endif
    <form method="get" action="{{ $indexRoute ? route($indexRoute) : url()->current() }}" class="admin-list-toolbar__search">
      @foreach($extraQuery as $ek => $ev)
        @if($ev !== null && $ev !== '')
          <input type="hidden" name="{{ $ek }}" value="{{ $ev }}">
        @endif
      @endforeach
      @if($trashed)
        <input type="hidden" name="trashed" value="1">
      @endif
      <div class="input-group input-group-sm">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="{{ $placeholder }}" autocomplete="off">
        <div class="input-group-append">
          <button class="btn btn-outline-secondary" type="submit">Tìm</button>
          @if($q !== null && $q !== '')
            <a class="btn btn-outline-secondary"
               href="{{ $indexRoute ? route($indexRoute, array_merge($extraQuery, $trashed ? ['trashed' => 1] : [])) : url()->current() }}">Xóa</a>
          @endif
        </div>
      </div>
    </form>
  </div>
  <div class="admin-list-toolbar__meta">
    @if($total !== null)
      <span class="text-muted small">{{ number_format($total) }} bản ghi</span>
    @endif
    @if($createRoute && ! $trashed)
      <a href="{{ route($createRoute, $createParams) }}" class="btn btn-sm btn-primary">{{ $createLabel }}</a>
    @endif
  </div>
</div>
