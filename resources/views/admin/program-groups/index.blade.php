@extends('admin.layouts.app')
@section('title', 'Nhóm chương trình')
@section('page_title', 'Nhóm chương trình')
@section('page_subtitle', 'Nhóm gắn với khóa học (Phân loại → Nhóm chương trình)')
@section('page_actions')
  <a href="{{ route('admin.course-taxonomies.index') }}" class="btn btn-sm btn-outline-secondary">← Lĩnh vực / Trình độ</a>
@endsection

@section('content')
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.program-groups.index',
      'createRoute' => 'admin.program-groups.create',
      'createLabel' => '+ Thêm nhóm',
      'placeholder' => 'Tìm theo tên nhóm…',
      'total' => $items->total(),
    ])
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">ID</th>
          <th>Nhóm</th>
          <th>Thứ tự</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          <tr>
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->short_title ?: $item->title,
                'meta' => collect([$item->title !== ($item->short_title ?: $item->title) ? $item->title : null, $item->slug ? 'slug: '.$item->slug : null])->filter()->implode(' · '),
                'editRoute' => 'admin.program-groups.edit',
                'destroyRoute' => 'admin.program-groups.destroy',
              ])
            </td>
            <td>{{ $item->sort_order }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="text-center text-muted py-4">Chưa có nhóm chương trình.</td></tr>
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
