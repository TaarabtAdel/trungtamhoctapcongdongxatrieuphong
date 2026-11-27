@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $editRoute = $editRoute ?? null;
  $editParams = $editParams ?? $item;
  $destroyRoute = $destroyRoute ?? null;
  $destroyParams = $destroyParams ?? $item;
  $restoreRoute = $restoreRoute ?? null;
  $forceRoute = $forceRoute ?? null;
  $viewUrl = $viewUrl ?? null;
  $id = is_object($item) ? $item->getKey() : $item;
  $extra = $extra ?? '';
  $mode = $mode ?? 'wp'; // wp | dropdown
@endphp
@if($mode === 'dropdown')
  <div class="dropdown admin-actions-dropdown" onclick="event.stopPropagation()">
    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
      Thao tác
    </button>
    <div class="dropdown-menu dropdown-menu-right">
      {!! $extra !!}
      @if($trashed)
        @if($restoreRoute)
          <form method="post" action="{{ route($restoreRoute, $id) }}">
            @csrf
            <button type="submit" class="dropdown-item text-success">Khôi phục</button>
          </form>
        @endif
        @if($forceRoute)
          <form method="post" action="{{ route($forceRoute, $id) }}" onsubmit="return confirm('Xóa vĩnh viễn? Không thể hoàn tác.')">
            @csrf @method('DELETE')
            <button type="submit" class="dropdown-item text-danger">Xóa hẳn</button>
          </form>
        @endif
      @else
        @if($editRoute)
          <a class="dropdown-item" href="{{ route($editRoute, $editParams) }}">Sửa</a>
        @endif
        @if($viewUrl)
          <a class="dropdown-item" href="{{ $viewUrl }}" target="_blank" rel="noopener">Xem</a>
        @endif
        @if($destroyRoute)
          <div class="dropdown-divider"></div>
          <form method="post" action="{{ route($destroyRoute, $destroyParams) }}" onsubmit="return confirm('Chuyển vào thùng rác?')">
            @csrf @method('DELETE')
            <button type="submit" class="dropdown-item text-danger">Xóa</button>
          </form>
        @endif
      @endif
    </div>
  </div>
@else
  @php $parts = []; @endphp
  <div class="row-actions" onclick="event.stopPropagation()">
    {!! $extra !!}
    @if($trashed)
      @if($restoreRoute)
        @php $parts[] = 'restore'; @endphp
        <span class="restore">
          <form method="post" action="{{ route($restoreRoute, $id) }}" class="d-inline">
            @csrf
            <button type="submit" class="row-actions__btn text-success">Khôi phục</button>
          </form>
        </span>
      @endif
      @if($forceRoute)
        @if($parts)<span class="row-actions__sep">|</span>@endif
        <span class="delete">
          <form method="post" action="{{ route($forceRoute, $id) }}" class="d-inline" onsubmit="return confirm('Xóa vĩnh viễn? Không thể hoàn tác.')">
            @csrf @method('DELETE')
            <button type="submit" class="row-actions__btn text-danger">Xóa hẳn</button>
          </form>
        </span>
      @endif
    @else
      @if($editRoute)
        @php $parts[] = 'edit'; @endphp
        <span class="edit"><a href="{{ route($editRoute, $editParams) }}">Sửa</a></span>
      @endif
      @if($viewUrl)
        @if($parts)<span class="row-actions__sep">|</span>@endif
        @php $parts[] = 'view'; @endphp
        <span class="view"><a href="{{ $viewUrl }}" target="_blank" rel="noopener">Xem</a></span>
      @endif
      @if($destroyRoute)
        @if($parts)<span class="row-actions__sep">|</span>@endif
        <span class="trash">
          <form method="post" action="{{ route($destroyRoute, $destroyParams) }}" class="d-inline" onsubmit="return confirm('Chuyển vào thùng rác?')">
            @csrf @method('DELETE')
            <button type="submit" class="row-actions__btn text-danger">Xóa</button>
          </form>
        </span>
      @endif
    @endif
  </div>
@endif
