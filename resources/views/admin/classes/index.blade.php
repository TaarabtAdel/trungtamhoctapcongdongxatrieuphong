@extends('admin.layouts.app')
@section('title', 'Lớp học')
@section('content')
@php
  $statusLabels = \App\Support\AdminLabels::classStatuses();
  $statusBadge = ['sap-mo'=>'secondary','dang-hoc'=>'success','ket-thuc'=>'light'];
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.classes.index',
      'createRoute' => 'admin.classes.create',
      'createLabel' => '+ Thêm lớp',
      'placeholder' => 'Tìm theo mã, tên lớp…',
      'total' => $items->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light">
          <tr>
            <th class="col-id">ID</th>
            <th>Lớp học</th>
            <th>HV</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->name,
                'meta' => collect([
                  $item->code ? 'Mã: '.$item->code : null,
                  $item->course?->title,
                  $item->teacher?->name ? 'GV: '.$item->teacher->name : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.classes.edit',
                'destroyRoute' => 'admin.classes.destroy',
                'restoreRoute' => 'admin.classes.restore',
                'forceRoute' => 'admin.classes.force-destroy',
                'extra' => $trashed ? '' : '<span class="edit"><a href="'.e(route('admin.classes.edit', ['class' => $item, 'tab' => 'diem-danh'])).'">Điểm danh</a></span><span class="row-actions__sep">|</span>',
              ])
            </td>
            <td>{{ count($item->student_ids ?? []) }}/{{ $item->capacity }}</td>
            <td><span class="badge badge-{{ $statusBadge[$item->status] ?? 'light' }}">{{ $statusLabels[$item->status] ?? $item->status }}</span></td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có lớp học.' }}</td></tr>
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
