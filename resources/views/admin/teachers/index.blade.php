@extends('admin.layouts.app')
@section('title', 'Giáo viên')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.teachers.index',
      'createRoute' => 'admin.teachers.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tên, ĐT…',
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
          <th>Điện thoại</th>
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
                  $item->email,
                  $item->title,
                  $item->unit,
                  is_array($item->specialties ?? null) ? implode(', ', $item->specialties) : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.teachers.edit',
                'destroyRoute' => 'admin.teachers.destroy',
                'restoreRoute' => 'admin.teachers.restore',
                'forceRoute' => 'admin.teachers.force-destroy',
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
