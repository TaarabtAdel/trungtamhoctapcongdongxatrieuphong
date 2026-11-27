@extends('admin.layouts.app')
@php
  $kind = $kind ?? ($post->kind ?: 'tin-tuc');
  $isNotice = $kind === 'thong-bao';
  $indexRoute = $indexRoute ?? ($isNotice ? 'admin.notices.index' : 'admin.news.index');
  $entity = $isNotice ? 'thông báo' : 'tin bài';
  $categories = $categories ?? collect();
  $statusLabels = ['nhap' => 'Nháp', 'cho-duyet' => 'Chờ duyệt', 'da-dang' => 'Đã đăng', 'tu-choi' => 'Từ chối'];
  $publicBase = $isNotice ? url('/thong-bao') : url('/tin-tuc');
  $permalink = $post->exists && $post->slug ? $post->publicUrl() : null;
@endphp
@section('title', $post->exists ? 'Sửa '.$entity : 'Thêm '.$entity)
@section('page_title', $post->exists ? 'Sửa '.$entity : 'Thêm '.$entity)
@section('page_subtitle', '')
@section('page_actions')
    <a href="{{ route($indexRoute) }}" class="btn btn-sm btn-outline-secondary">← Danh sách</a>
    @if($post->exists && $post->status === 'da-dang' && $post->slug)
        <a href="{{ $post->publicUrl() }}" class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener">Xem trên web ↗</a>
    @endif
@endsection

@section('content')

<form method="post"
      action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      enctype="multipart/form-data"
      class="wp-edit"
      id="postEditForm">
    @csrf
    @if ($post->exists) @method('PUT') @endif

    <div class="wp-edit__layout">
        <div class="wp-edit__main">
            <div class="wp-title-wrap">
                <label class="sr-only" for="post_title">Tiêu đề</label>
                <input id="post_title"
                       name="title"
                       class="wp-title-input"
                       value="{{ old('title', $post->title) }}"
                       placeholder="Nhập tiêu đề tại đây"
                       required
                       autocomplete="off">
            </div>

            <input type="hidden" name="kind" value="{{ $kind }}">
            <div class="wp-permalink">
                <strong>Đường dẫn cố định:</strong>
                <span class="wp-permalink__base">{{ $publicBase }}/</span>
                @if($post->exists && $post->slug)
                    <input type="hidden" name="slug" value="{{ $post->slug }}">
                    <span class="wp-permalink__slug" style="border:0;background:transparent;padding:0">{{ $post->slug }}</span>
                    @if($permalink)
                        <a class="wp-permalink__view" href="{{ $permalink }}" target="_blank" rel="noopener">Xem</a>
                    @endif
                @else
                    <span class="text-muted small">sẽ tự sinh từ tiêu đề khi lưu</span>
                @endif
            </div>

            <div class="wp-metabox">
                <div class="wp-metabox__head">Nội dung</div>
                <div class="wp-metabox__body wp-metabox__body--flush">
                    <textarea name="content" class="form-control rich-editor rich-editor--post" rows="16">{{ old('content', $post->content) }}</textarea>
                </div>
            </div>

            <div class="wp-metabox">
                <div class="wp-metabox__head">Tóm tắt (Excerpt)</div>
                <div class="wp-metabox__body">
                    <textarea name="summary" class="form-control" rows="3" placeholder="Đoạn mô tả ngắn hiện trên danh sách tin / SEO">{{ old('summary', $post->summary) }}</textarea>
                    <small class="form-text text-muted mb-0">Tùy chọn. Nếu để trống, website có thể lấy đoạn đầu nội dung.</small>
                </div>
            </div>

            @if($post->review_note)
                <div class="alert alert-warning small">Ghi chú duyệt: {{ $post->review_note }}</div>
            @endif
        </div>

        <aside class="wp-edit__side">
            <div class="wp-metabox wp-metabox--publish">
                <div class="wp-metabox__head">
                    Xuất bản
                    @if($post->exists)
                        @include('admin.partials.status-badge', ['status' => $post->status])
                    @endif
                </div>
                <div class="wp-metabox__body">
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="status" class="form-control select2" data-placeholder="Chọn trạng thái">
                            @foreach ($statusLabels as $st => $label)
                                <option value="{{ $st }}" @selected(old('status', $post->status) === $st)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ngày đăng</label>
                        <input type="date" name="published_date" class="form-control" value="{{ old('published_date', optional($post->published_date)->format('Y-m-d')) }}">
                    </div>
                    @if($post->exists)
                        <div class="wp-publish-meta small text-muted mb-3">
                            @if($post->created_at)
                                <div>Tạo: {{ $post->created_at->format('d/m/Y H:i') }}</div>
                            @endif
                            @if($post->updated_at)
                                <div>Sửa lần cuối: {{ $post->updated_at->format('d/m/Y H:i') }}</div>
                            @endif
                            <div>Lượt xem: {{ number_format((int) $post->views, 0, ',', '.') }}</div>
                        </div>
                    @endif
                    <div class="wp-publish-actions">
                        <a href="{{ route($indexRoute) }}" class="btn btn-outline-secondary btn-sm">Hủy</a>
                        <button class="btn btn-primary btn-sm" type="submit">
                            {{ old('status', $post->status) === 'da-dang' || $post->status === 'da-dang' ? 'Cập nhật' : 'Lưu '.$entity }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="wp-metabox">
                <div class="wp-metabox__head">Phân loại</div>
                <div class="wp-metabox__body">
                    <div class="form-group">
                        <label>Loại</label>
                        <input class="form-control" value="{{ $isNotice ? 'Thông báo' : 'Tin tức' }}" disabled>
                    </div>
                    <div class="form-group mb-0">
                        <label>Danh mục</label>
                        <select name="post_category_id" class="form-control select2" data-placeholder="Chọn danh mục">
                            <option value="">— Không chọn —</option>
                            @foreach($categories as $cat)
                              <option value="{{ $cat->id }}" @selected((string) old('post_category_id', $post->post_category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted mb-0">
                          Quản lý tại
                          <a href="{{ route('admin.post-categories.index', ['kind' => $kind]) }}">Danh mục tin</a>
                        </small>
                    </div>
                </div>
            </div>

            <div class="wp-metabox">
                <div class="wp-metabox__head">Ảnh đại diện</div>
                <div class="wp-metabox__body">
                    @include('admin.partials.image-crop-field', [
                        'name' => 'image_file',
                        'label' => 'Upload ảnh nổi bật',
                        'aspect' => '3/2',
                        'width' => 1200,
                        'height' => 800,
                        'preview' => \App\Support\MediaUpload::url($post->image),
                    ])
                    <div class="form-group mb-0 mt-3">
                        <label>Hoặc URL ảnh</label>
                        <input name="image" class="form-control form-control-sm" value="{{ old('image', $post->image) }}" placeholder="https://… hoặc đường dẫn storage">
                    </div>
                </div>
            </div>

            <div class="wp-metabox">
                <div class="wp-metabox__head">Tác giả &amp; hiển thị</div>
                <div class="wp-metabox__body">
                    <div class="form-group">
                        <label>Tác giả</label>
                        <input name="author" class="form-control" value="{{ old('author', $post->author) }}" placeholder="Ban biên tập">
                    </div>
                    <div class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" name="featured" value="1" id="featured" @checked(old('featured', $post->featured))>
                        <label class="form-check-label" for="featured">Ghim nổi bật trang chủ</label>
                    </div>
                </div>
            </div>

        </aside>
    </div>
</form>

@if($post->exists)
  <div class="wp-edit__workflow mt-3">
    <div class="wp-metabox">
      <div class="wp-metabox__head">
        Quy trình duyệt
        @include('admin.partials.status-badge', ['status' => $post->status])
      </div>
      <div class="wp-metabox__body">
        <div class="workflow-actions d-flex flex-wrap align-items-center" style="gap:.5rem">
          @if(in_array($post->status, ['nhap','tu-choi'], true))
            <form method="post" action="{{ route('admin.posts.submit', $post) }}">@csrf
              <button class="btn btn-outline-primary btn-sm" type="submit">Gửi duyệt</button>
            </form>
          @endif
          @if($post->status === 'cho-duyet' && in_array(auth()->user()->role, ['admin','reviewer'], true))
            <form method="post" action="{{ route('admin.posts.approve', $post) }}">@csrf
              <input type="hidden" name="review_note" value="Đã duyệt">
              <button class="btn btn-success btn-sm" type="submit">Duyệt &amp; đăng</button>
            </form>
            <form method="post" action="{{ route('admin.posts.reject', $post) }}" class="form-inline d-flex flex-wrap" style="gap:.5rem">@csrf
              <input name="review_note" class="form-control form-control-sm" placeholder="Lý do từ chối" required style="min-width:12rem">
              <button class="btn btn-danger btn-sm" type="submit">Từ chối</button>
            </form>
          @endif
          @if(!in_array($post->status, ['nhap','tu-choi','cho-duyet'], true) || ($post->status === 'cho-duyet' && !in_array(auth()->user()->role, ['admin','reviewer'], true)))
            <span class="small text-muted">Không có thao tác duyệt với vai trò hiện tại.</span>
          @endif
        </div>
      </div>
    </div>
  </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.tthtcdInitEditor) {
    tthtcdInitEditor('textarea.rich-editor--post', {
      height: 720,
      min_height: 720,
      max_height: 1400,
      menubar: 'file edit view insert format tools table help',
      plugins: 'lists link image table code autoresize wordcount media',
      toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright | bullist numlist outdent indent | link image media table | removeformat code',
      autoresize_bottom_margin: 24,
    });
  }
});
</script>
@endpush
