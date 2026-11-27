@extends('admin.layouts.app')
@php
  $kind = $kind ?? 'tin-tuc';
  $isNotice = $kind === 'thong-bao';
  $pageTitle = $isNotice ? 'Thông báo' : 'Tin tức';
  $indexRoute = $indexRoute ?? ($isNotice ? 'admin.notices.index' : 'admin.news.index');
  $createRoute = $createRoute ?? ($isNotice ? 'admin.notices.create' : 'admin.news.create');
  $trashed = $trashed ?? request()->boolean('trashed');
  $trashCount = $trashCount ?? 0;
  $categories = $categories ?? collect();
@endphp
@section('title', $pageTitle)
@section('page_title', $pageTitle)
@section('page_subtitle', $isNotice ? 'Thông báo nội bộ / công khai của Trung tâm' : 'Tin bài và quy trình duyệt đăng')
@section('page_actions')
  <a href="{{ route('admin.post-categories.index', ['kind' => $kind]) }}" class="btn btn-sm btn-outline-secondary">Danh mục</a>
@endsection

@section('content')
<div class="card card-panel">
  <div class="card-header p-0 border-0">
    @include('admin.partials.list-toolbar', [
      'indexRoute' => $indexRoute,
      'createRoute' => $createRoute,
      'createLabel' => $isNotice ? '+ Thêm thông báo' : '+ Thêm tin bài',
      'placeholder' => 'Tìm theo tiêu đề, tác giả…',
      'total' => $posts->total(),
      'trashed' => $trashed,
      'trashCount' => $trashCount,
    ])
  </div>
  @if($categories->isNotEmpty() && ! $trashed)
    <div class="px-3 pt-2 pb-0">
      <div class="d-flex flex-wrap align-items-center" style="gap:.4rem">
        <span class="small text-muted">Danh mục:</span>
        <a class="btn btn-sm {{ ! request('category_id') ? 'btn-primary' : 'btn-outline-secondary' }}"
           href="{{ route($indexRoute) }}">Tất cả</a>
        @foreach($categories as $cat)
          <a class="btn btn-sm {{ (string) request('category_id') === (string) $cat->id ? 'btn-primary' : 'btn-outline-secondary' }}"
             href="{{ route($indexRoute, ['category_id' => $cat->id]) }}">{{ $cat->name }}</a>
        @endforeach
      </div>
    </div>
  @endif
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead>
          <tr>
            <th class="col-id">ID</th>
            <th>Tiêu đề</th>
            <th>Trạng thái</th>
            <th>Ngày</th>
          </tr>
        </thead>
        <tbody>
        @forelse ($posts as $post)
          <tr class="{{ $trashed ? 'is-trashed' : '' }}">
            <td class="col-id">{{ $post->id }}</td>
            <td>
              @include('admin.partials.list-primary', [
                'item' => $post,
                'title' => $post->title.($post->featured ? ' ★' : ''),
                'meta' => collect([
                  $post->categoryLabel(),
                  $post->author ? 'Tác giả: '.$post->author : null,
                ])->filter()->implode(' · '),
                'trashed' => $trashed,
                'editRoute' => 'admin.posts.edit',
                'destroyRoute' => 'admin.posts.destroy',
                'restoreRoute' => 'admin.posts.restore',
                'forceRoute' => 'admin.posts.force-destroy',
                'viewUrl' => ($post->status === 'da-dang' && $post->slug) ? $post->publicUrl() : null,
              ])
            </td>
            <td>@include('admin.partials.status-badge', ['status' => $post->status])</td>
            <td>{{ $post->published_date?->format('d/m/Y') ?: '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">{{ $trashed ? 'Thùng rác trống.' : ($isNotice ? 'Chưa có thông báo.' : 'Chưa có tin bài.') }}</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if ($posts->hasPages())
    <div class="card-footer">{{ $posts->links() }}</div>
  @endif
</div>
@endsection
