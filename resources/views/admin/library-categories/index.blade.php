@extends('admin.layouts.app')
@section('title', 'Danh mục thư viện')
@section('page_title', 'Danh mục thư viện')
@section('page_subtitle', 'Phân loại ebook (nguồn Thư viện tỉnh Quảng Trị / sachweb)')
@section('page_actions')
  <a href="{{ route('admin.library.index') }}" class="btn btn-sm btn-outline-secondary">← Học liệu</a>
@endsection

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.library-categories.index',
      'createRoute' => 'admin.library-categories.create',
      'createLabel' => '+ Thêm danh mục',
      'placeholder' => 'Tìm danh mục…',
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
                  $item->slug ? 'slug: '.$item->slug : null,
                  $item->external_id ? 'sachweb idbook='.$item->external_id : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.library-categories.edit',
                'destroyRoute' => 'admin.library-categories.destroy',
                'restoreRoute' => 'admin.library-categories.restore',
                'forceRoute' => 'admin.library-categories.force-destroy',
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
