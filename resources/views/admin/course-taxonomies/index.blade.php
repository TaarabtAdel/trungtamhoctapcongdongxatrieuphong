@extends('admin.layouts.app')
@section('title', 'Phân loại khóa học')
@section('page_title', 'Phân loại khóa học')
@section('page_subtitle', 'Lĩnh vực và trình độ dùng khi biên tập / lọc khóa học')

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $kind = $kind ?? 'linh-vuc';
  $extraQuery = ['kind' => $kind];
@endphp
<div class="card card-panel mb-3">
  <div class="card-body py-2">
    <div class="d-flex flex-wrap align-items-center" style="gap:.5rem">
      <span class="small text-muted mr-1">Loại:</span>
      @foreach($kindLabels as $k => $label)
        <a class="btn btn-sm {{ $kind === $k ? 'btn-primary' : 'btn-outline-secondary' }}"
           href="{{ route('admin.course-taxonomies.index', array_filter(['kind' => $k, 'trashed' => $trashed ?: null, 'q' => request('q')])) }}">{{ $label }}</a>
      @endforeach
      <a class="btn btn-sm btn-outline-secondary ml-auto" href="{{ route('admin.program-groups.index') }}">Nhóm chương trình →</a>
    </div>
  </div>
</div>
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.course-taxonomies.index',
      'createRoute' => 'admin.course-taxonomies.create',
      'createParams' => $extraQuery,
      'createLabel' => '+ Thêm '.($kindLabels[$kind] ?? 'mục'),
      'placeholder' => 'Tìm theo tên…',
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
          <th>Tên</th>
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
                'editRoute' => 'admin.course-taxonomies.edit',
                'destroyRoute' => 'admin.course-taxonomies.destroy',
                'restoreRoute' => 'admin.course-taxonomies.restore',
                'forceRoute' => 'admin.course-taxonomies.force-destroy',
              ])
            </td>
            <td>{{ $item->sort_order }}</td>
            <td>{{ $item->published ? 'Có' : 'Ẩn' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có mục nào.' }}</td></tr>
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
