@php
  /** @var array $bar */
  $user = $bar['user'];
@endphp
<div class="admin-bar" role="navigation" aria-label="Thanh công cụ quản trị">
  <div class="admin-bar__inner">
    <div class="admin-bar__left">
      <a class="admin-bar__brand" href="{{ $bar['dashboard_url'] }}">Quản trị</a>
      @if(!empty($bar['edit_url']))
        <a class="admin-bar__edit" href="{{ $bar['edit_url'] }}">{{ $bar['edit_label'] ?? 'Chỉnh sửa' }}</a>
      @endif
      @if(!empty($bar['list_url']))
        <a class="admin-bar__link" href="{{ $bar['list_url'] }}">{{ $bar['list_label'] ?? 'Danh sách' }}</a>
      @endif
    </div>
    <div class="admin-bar__right">
      <span class="admin-bar__user">{{ $user->displayLabel() }}</span>
      <form method="post" action="{{ route('logout') }}" class="admin-bar__logout-form">
        @csrf
        <button type="submit" class="admin-bar__link admin-bar__logout">Đăng xuất</button>
      </form>
    </div>
  </div>
</div>
