@extends('admin.layouts.app')
@section('title', 'Người dùng')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $roleLabels = config('tthtcd.role_labels', []);
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.users.index',
      'createRoute' => 'admin.users.create',
      'createLabel' => '+ Thêm',
      'placeholder' => 'Tìm theo tên, email…',
      'total' => $items->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">ID</th>
          <th>Người dùng</th>
          <th>Vai trò</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->display_name ?: $item->name,
                'meta' => $item->email,
                'trashed' => $trashed,
                'editRoute' => 'admin.users.edit',
                'destroyRoute' => 'admin.users.destroy',
                'restoreRoute' => 'admin.users.restore',
                'forceRoute' => 'admin.users.force-destroy',
              ])
            </td>
            <td>{{ $roleLabels[$item->role] ?? $item->role }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có dữ liệu.' }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
  @endif
</div>
@endsection
