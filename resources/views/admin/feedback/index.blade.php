@extends('admin.layouts.app')
@section('title', 'Phản ánh – góp ý')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.feedback.index',
      'createRoute' => null,
      'createLabel' => '',
      'placeholder' => 'Tìm theo tiêu đề, người gửi…',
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
          <th>Tiêu đề</th>
          <th>Trạng thái</th>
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
                  $item->kind ? 'Loại: '.\App\Support\AdminLabels::feedbackKind($item->kind) : null,
                  $item->full_name ? 'Gửi: '.$item->full_name : null,
                  $item->email ?: null,
                  $item->phone ?: null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.feedback.edit',
                'destroyRoute' => 'admin.feedback.destroy',
                'restoreRoute' => 'admin.feedback.restore',
                'forceRoute' => 'admin.feedback.force-destroy',
              ])
            </td>
            <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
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
