@extends('admin.layouts.app')
@section('title', 'Văn bản – tài liệu')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.documents.index',
      'createRoute' => 'admin.documents.create',
      'createLabel' => '+ Thêm mới',
      'placeholder' => 'Tìm theo số hiệu, tiêu đề…',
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
          <th>Ngày BH</th>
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
                  $item->code ? 'Số: '.$item->code : null,
                  $item->doc_type,
                  $item->level,
                  $item->issuer,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.documents.edit',
                'destroyRoute' => 'admin.documents.destroy',
                'restoreRoute' => 'admin.documents.restore',
                'forceRoute' => 'admin.documents.force-destroy',
                'viewUrl' => $item->slug ? route('documents.show', $item) : null,
              ])
            </td>
            <td>{{ optional($item->issue_date)->format('d/m/Y') ?: '—' }}</td>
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
