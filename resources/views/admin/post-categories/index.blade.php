@extends('admin.layouts.app')
@section('title', 'Danh mục tin')
@section('page_title', 'Danh mục tin')
@section('page_subtitle', 'Chuyên mục cho Tin tức và Thông báo')

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $kind = $kind ?? null;
  $extraQuery = $kind ? ['kind' => $kind] : [];
@endphp
<div class="card card-panel mb-3">
  <div class="card-body py-2">
    <div class="d-flex flex-wrap align-items-center" style="gap:.5rem">
      <span class="small text-muted mr-1">Lọc loại:</span>
      <a class="btn btn-sm {{ ! $kind ? 'btn-primary' : 'btn-outline-secondary' }}"
         href="{{ route('admin.post-categories.index', array_filter(['trashed' => $trashed ?: null, 'q' => request('q')])) }}">Tất cả</a>
      @foreach($kindLabels as $k => $label)
        <a class="btn btn-sm {{ $kind === $k ? 'btn-primary' : 'btn-outline-secondary' }}"
           href="{{ route('admin.post-categories.index', array_filter(['kind' => $k, 'trashed' => $trashed ?: null, 'q' => request('q')])) }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>
</div>
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.post-categories.index',
      'createRoute' => 'admin.post-categories.create',
      'createParams' => $extraQuery,
      'createLabel' => '+ Thêm danh mục',
      'placeholder' => 'Tìm theo tên danh mục…',
      'total' => $items->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
      'extraQuery' => $extraQuery,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">ID</th>
          <th>Danh mục</th>
          <th>Thứ tự</th>
          <th>Hiển thị</th>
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
                  $kindLabels[$item->kind] ?? $item->kind,
                  $item->slug ? 'slug: '.$item->slug : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.post-categories.edit',
                'destroyRoute' => 'admin.post-categories.destroy',
                'restoreRoute' => 'admin.post-categories.restore',
                'forceRoute' => 'admin.post-categories.force-destroy',
              ])
            </td>
            <td>{{ $item->sort_order }}</td>
            <td>{{ $item->published ? 'Có' : 'Ẩn' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có danh mục.' }}</td></tr>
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
