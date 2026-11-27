@extends('admin.layouts.app')
@section('title', 'Trang')
@section('page_title', 'Trang')
@section('page_subtitle', 'Quản lý nội dung trang tĩnh (giới thiệu, suốt đời, liên kết…)')

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.pages.index',
      'createRoute' => 'admin.pages.create',
      'createLabel' => '+ Thêm trang',
      'placeholder' => 'Tìm theo tiêu đề, đường dẫn…',
      'total' => $pages->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead>
          <tr>
            <th class="col-id">ID</th>
            <th>Tiêu đề</th>
            <th>Loại</th>
            <th>Trạng thái</th>
          </tr>
        </thead>
        <tbody>
        @forelse ($pages as $page)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $page->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $page,
                'title' => $page->title.($page->is_system ? ' · hệ thống' : ''),
                'meta' => collect([
                  $page->path,
                  $page->slug ? 'slug: '.$page->slug : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.pages.edit',
                'destroyRoute' => $page->is_system ? null : 'admin.pages.destroy',
                'restoreRoute' => 'admin.pages.restore',
                'forceRoute' => 'admin.pages.force-destroy',
                'viewUrl' => (! $trashed && $page->published) ? $page->publicUrl() : null,
              ])
            </td>
            <td>
              @if($page->body_type === 'links')
                <span class="badge badge-info">Liên kết</span>
              @else
                <span class="badge badge-secondary">HTML</span>
              @endif
            </td>
            <td>
              @if($page->published)
                <span class="badge badge-success">Đã đăng</span>
              @else
                <span class="badge badge-light">Ẩn</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có trang.' }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if ($pages->hasPages())
    <div class="card-footer">{{ $pages->links() }}</div>
  @endif
</div>
@endsection
