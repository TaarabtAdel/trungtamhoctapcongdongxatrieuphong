@extends('admin.layouts.app')
@section('title', 'Thư viện số')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.library.index',
      'createRoute' => 'admin.library.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo tên, tác giả…',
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
          <th>Tên học liệu</th>
          <th>Lượt xem</th>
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
                  $item->type ? 'Loại: '.\App\Support\AdminLabels::libraryType($item->type) : null,
                  $item->format,
                  $item->author ? 'TG: '.$item->author : null,
                  $item->group_slug ? 'Nhóm: '.$item->group_slug : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.library.edit',
                'destroyRoute' => 'admin.library.destroy',
                'restoreRoute' => 'admin.library.restore',
                'forceRoute' => 'admin.library.force-destroy',
                'viewUrl' => $item->slug ? route('library.show', $item) : null,
              ])
            </td>
            <td>{{ number_format((int) $item->views, 0, ',', '.') }}</td>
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
