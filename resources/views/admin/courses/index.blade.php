@extends('admin.layouts.app')
@section('title', 'Khóa học')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.courses.index',
      'createRoute' => 'admin.courses.create',
      'createLabel' => '+ Thêm khóa học',
      'placeholder' => 'Tìm theo tên khóa…',
      'total' => $courses->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">ID</th>
          <th style="width:72px">Ảnh</th>
          <th>Khóa học</th>
          <th>Công khai</th>
        </tr></thead>
        <tbody>
        @forelse($courses as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              <img src="{{ $item->coverUrl() }}" alt="" width="56" height="40"
                   style="width:56px;height:40px;object-fit:cover;border-radius:3px;display:block;background:#eee">
            </td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->title,
                'meta' => collect([
                  $item->programGroup?->short_title ?: $item->programGroup?->title,
                  $item->teacher?->name ? 'GV: '.$item->teacher->name : null,
                  \App\Support\AdminLabels::mode($item->mode),
                  $item->source === 'ngoai' ? 'Nguồn ngoài' : null,
                  $item->subject ? 'Lĩnh vực: '.$item->subject : null,
                  $item->level ? 'Trình độ: '.$item->level : null,
                  $item->hours ? $item->hours.' giờ' : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.courses.edit',
                'destroyRoute' => 'admin.courses.destroy',
                'restoreRoute' => 'admin.courses.restore',
                'forceRoute' => 'admin.courses.force-destroy',
                'viewUrl' => $item->published && $item->slug ? route('courses.show', $item) : null,
              ])
            </td>
            <td>{{ $item->published ? 'Có' : 'Không' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có dữ liệu.' }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($courses->hasPages())
    <div class="card-footer">{{ $courses->links() }}</div>
  @endif
</div>
@endsection
