@extends('admin.layouts.app')
@section('title', 'Điểm danh')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.sessions.index',
      'createRoute' => 'admin.sessions.create',
      'createLabel' => '+ Thêm buổi',
      'placeholder' => 'Tìm theo chủ đề…',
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
          <th>Buổi học</th>
          <th>Ngày</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->topic ?: ('Buổi #'.$item->id),
                'meta' => collect([
                  $item->classRoom?->name ? 'Lớp: '.$item->classRoom->name : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.sessions.edit',
                'destroyRoute' => 'admin.sessions.destroy',
                'restoreRoute' => 'admin.sessions.restore',
                'forceRoute' => 'admin.sessions.force-destroy',
              ])
            </td>
            <td>{{ $item->session_date?->format('d/m/Y') ?: '—' }}</td>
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
