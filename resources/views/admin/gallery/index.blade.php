@extends('admin.layouts.app')
@section('title', 'Hình ảnh – video')
@section('page_title', 'Hình ảnh – video')
@section('page_subtitle', 'Album ảnh, phóng sự và video hoạt động của Trung tâm')
@section('page_actions')
  <a href="{{ route('gallery.public') }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
@endsection

@section('content')
@php
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $album = $album ?? '';
  $type = $type ?? '';
@endphp
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => 'admin.gallery.index',
      'createRoute' => 'admin.gallery.create',
      'createLabel' => '+ Thêm media',
      'placeholder' => 'Tìm theo tiêu đề, album…',
      'total' => $items->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
      'extraQuery' => array_filter(['album' => $album ?: null, 'type' => $type ?: null]),
    ])
  </div>

  @if(! $trashed)
  <div class="px-3 py-2 border-bottom bg-light">
    <form method="get" class="form-inline flex-wrap" action="{{ route('admin.gallery.index') }}">
      @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif
      <label class="mr-2 mb-1 small text-muted">Album</label>
      <select name="album" class="form-control form-control-sm mr-3 mb-1" onchange="this.form.submit()">
        <option value="">Tất cả album</option>
        @foreach($albums as $a)
          <option value="{{ $a }}" @selected($album === $a)>{{ $a }}</option>
        @endforeach
      </select>
      <label class="mr-2 mb-1 small text-muted">Loại</label>
      <select name="type" class="form-control form-control-sm mr-3 mb-1" onchange="this.form.submit()">
        <option value="">Ảnh + video</option>
        <option value="image" @selected($type === 'image')>Ảnh</option>
        <option value="video" @selected($type === 'video')>Video</option>
      </select>
      @if($album || $type)
        <a href="{{ route('admin.gallery.index', array_filter(['q' => request('q') ?: null])) }}" class="btn btn-sm btn-link mb-1">Xóa lọc</a>
      @endif
    </form>
  </div>
  @endif

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light"><tr>
          <th class="col-id">ID</th>
          <th style="width:72px">Media</th>
          <th>Tiêu đề</th>
          <th>Album</th>
          <th>Loại</th>
          <th>Ngày</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
          @php
            $thumb = $item->coverUrl();
            $photoCount = (int) ($item->photos_count ?? $item->photoCount());
          @endphp
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $item->id }}</td>
            <td>
              @if($thumb)
                <a href="{{ route('admin.gallery.edit', $item) }}" class="d-inline-block">
                  <img src="{{ $thumb }}" alt="" class="rounded" style="width:56px;height:42px;object-fit:cover;background:#eee">
                </a>
              @else
                <span class="text-muted small">—</span>
              @endif
            </td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $item,
                'title' => $item->title,
                'meta' => collect([
                  $item->type === 'image' ? ($photoCount.' ảnh') : null,
                  $item->duration ? 'Thời lượng: '.$item->duration : null,
                  $item->external_url ? 'Có URL ngoài' : null,
                  $item->summary ? \Illuminate\Support\Str::limit($item->summary, 60) : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.gallery.edit',
                'destroyRoute' => 'admin.gallery.destroy',
                'restoreRoute' => 'admin.gallery.restore',
                'forceRoute' => 'admin.gallery.force-destroy',
                'viewUrl' => route('gallery.public', array_filter(['album' => $item->album ?: null])),
              ])
            </td>
            <td>{{ $item->album ?: '—' }}</td>
            <td>
              @if($item->type === 'video')
                <span class="badge badge-warning">Video</span>
              @else
                <span class="badge badge-success">Album ảnh</span>
              @endif
            </td>
            <td>{{ optional($item->item_date)->format('d/m/Y') ?: '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : 'Chưa có dữ liệu.' }}</td></tr>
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
