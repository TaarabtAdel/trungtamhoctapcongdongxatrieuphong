@extends('admin.layouts.app')
@section('title', 'Kế hoạch học tập')
@section('page_title', 'Kế hoạch học tập')
@section('page_subtitle', 'Kế hoạch năm, chương trình — nội dung và file đính kèm')
@section('page_actions')
  <a href="{{ route('plan') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
@endsection

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.plans.index',
      'createRoute' => 'admin.plans.create',
      'createLabel' => '+ Thêm kế hoạch',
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
          <th>Năm</th>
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
                  $item->issuer,
                  $item->published ? null : 'Nháp',
                  $item->file_path ? 'Có file' : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.plans.edit',
                'destroyRoute' => 'admin.plans.destroy',
                'restoreRoute' => 'admin.plans.restore',
                'forceRoute' => 'admin.plans.force-destroy',
                'viewUrl' => ($item->slug && $item->published) ? route('plan.show', $item) : null,
              ])
            </td>
            <td>{{ $item->year ?: '—' }}</td>
            <td>{{ optional($item->issue_date)->format('d/m/Y') ?: '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có dữ liệu.' }}</td></tr>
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
