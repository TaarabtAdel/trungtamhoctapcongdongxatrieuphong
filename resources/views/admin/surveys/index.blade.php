@extends('admin.layouts.app')
@section('title', 'Khảo sát nhu cầu')
@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.surveys.index',
      'createRoute' => null,
      'createLabel' => '',
      'placeholder' => 'Tìm theo góp ý, nhóm tuổi…',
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
          <th>Phản hồi</th>
          <th>Hình thức</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->age_group ?: ('Phản hồi #'.$item->id),
                'meta' => collect([
                  is_array($item->topics) ? implode(', ', $item->topics) : null,
                  $item->suggestion ? \Illuminate\Support\Str::limit(strip_tags($item->suggestion), 100) : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => null,
                'destroyRoute' => 'admin.surveys.destroy',
                'restoreRoute' => 'admin.surveys.restore',
                'forceRoute' => 'admin.surveys.force-destroy',
              ])
            </td>
            <td>{{ \App\Support\AdminLabels::mode($item->mode) }}</td>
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
