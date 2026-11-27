@extends('admin.layouts.app')
@section('title', 'Gương học tập')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.exemplary.index',
      'createRoute' => 'admin.exemplary.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tên, '.$setting->localityLabel().'…',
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
          <th>Tên</th>
          <th>Lượt xem</th>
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
                  $item->category ? 'Danh hiệu: '.$item->category : null,
                  $item->village ? $setting->localityLabel().': '.$item->village : null,
                  $item->headline,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.exemplary.edit',
                'destroyRoute' => 'admin.exemplary.destroy',
                'restoreRoute' => 'admin.exemplary.restore',
                'forceRoute' => 'admin.exemplary.force-destroy',
                'viewUrl' => $item->slug ? route('exemplary.show', $item) : null,
              ])
            </td>
            <td>{{ number_format((int) ($item->views ?? 0), 0, ',', '.') }}</td>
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
