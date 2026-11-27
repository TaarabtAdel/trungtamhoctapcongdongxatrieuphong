@extends('admin.layouts.app')
@section('title', 'Học viên')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.students.index',
      'createRoute' => 'admin.students.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tên, địa chỉ, ĐT…',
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
                  $item->email,
                  $item->gender,
                  $item->birth_year ? 'NS: '.$item->birth_year : null,
                  $item->village ? 'Địa chỉ: '.$item->village : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.students.edit',
                'destroyRoute' => 'admin.students.destroy',
                'restoreRoute' => 'admin.students.restore',
                'forceRoute' => 'admin.students.force-destroy',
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
