@extends('admin.layouts.app')
@section('title', 'Lịch hoạt động')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.events.index',
      'createRoute' => 'admin.events.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tiêu đề, địa điểm…',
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
          <th>Sự kiện</th>
          <th>Ngày</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->title,
                'meta' => collect([
                  $item->kind ? 'Loại: '.\App\Support\AdminLabels::eventKind($item->kind) : null,
                  $item->location,
                  $item->audience ? 'Đối tượng: '.$item->audience : null,
                  $item->host ? 'Chủ trì: '.$item->host : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.events.edit',
                'destroyRoute' => 'admin.events.destroy',
                'restoreRoute' => 'admin.events.restore',
                'forceRoute' => 'admin.events.force-destroy',
              ])
            </td>
            <td>
              {{ optional($item->event_date)->format('d/m/Y') ?: '—' }}
              @if($item->start_time)
                <div class="small text-muted">{{ $item->start_time }}@if($item->end_time)–{{ $item->end_time }}@endif</div>
              @endif
            </td>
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
