@extends('admin.layouts.app')
@section('title', 'Tổ chức – nhân sự')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $groups = \App\Support\PublicSiteMap::staffGroups();
@endphp
<p class="text-muted mb-3">
  Trang công khai:
  <a href="{{ route('staff.public') }}" target="_blank" rel="noopener">/to-chuc-nhan-su</a>
  — thêm/sửa tại đây là hiện ngay ngoài website.
</p>
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.staff.index',
      'createRoute' => 'admin.staff.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tên, chức vụ…',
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
          <th>Họ tên</th>
          <th>ĐT</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->name,
                'meta' => collect([
                  $item->position,
                  $groups[$item->group_key] ?? $item->group_key,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.staff.edit',
                'destroyRoute' => 'admin.staff.destroy',
                'restoreRoute' => 'admin.staff.restore',
                'forceRoute' => 'admin.staff.force-destroy',
              ])
            </td>
            <td>{{ $item->phone ?: '—' }}</td>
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
