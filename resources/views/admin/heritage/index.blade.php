@extends('admin.layouts.app')
@section('title', 'Di tích lịch sử')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.heritage.index',
      'createRoute' => 'admin.heritage.create',
      'createLabel' => '+ Thêm di tích',
      'placeholder' => 'Tìm theo tên, địa điểm…',
      'total' => $sites->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">TT</th>
          <th style="width:72px">Ảnh</th>
          <th>Tên di tích</th>
          <th>Cấp</th>
        </tr></thead>
        <tbody>
        @forelse($sites as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->sort_order ?: $item->id }}</td>
            <td>
              <img src="{{ $item->coverUrl() }}" alt="" width="56" height="40"
                   style="width:56px;height:40px;object-fit:cover;border-radius:3px;display:block">
            </td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->name,
                'meta' => collect([
                  $item->kind ? 'Loại: '.$item->kind : null,
                  $item->location,
                  $item->managed_by,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.heritage.edit',
                'destroyRoute' => 'admin.heritage.destroy',
                'restoreRoute' => 'admin.heritage.restore',
                'forceRoute' => 'admin.heritage.force-destroy',
                'viewUrl' => route('heritage.show', $item),
              ])
            </td>
            <td>{{ $item->rank ?: '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có dữ liệu.' }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($sites->hasPages())
    <div class="card-footer">{{ $sites->links() }}</div>
  @endif
</div>
@endsection
