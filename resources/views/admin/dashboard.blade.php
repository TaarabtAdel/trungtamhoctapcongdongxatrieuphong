@extends('admin.layouts.app')

@section('title', 'Bảng điều khiển')
@section('page_title', 'Bảng điều khiển')
@section('page_subtitle', 'Tổng quan vận hành nội dung, khóa học và hộp thư của Trung tâm')

@section('content')
<div class="kpi-grid">
    <div class="kpi-card">
        <a href="{{ route('admin.courses.index') }}">
            <div class="kpi-card__value">{{ $stats['courses'] }}</div>
            <div class="kpi-card__label">Khóa học công khai</div>
        </a>
    </div>
    <div class="kpi-card">
        <a href="{{ route('admin.news.index') }}">
            <div class="kpi-card__value">{{ $stats['posts'] }}</div>
            <div class="kpi-card__label">Tin đã đăng</div>
        </a>
    </div>
    <div class="kpi-card is-warn">
        <a href="{{ route('admin.news.index') }}">
            <div class="kpi-card__value">{{ $stats['pending_posts'] }}</div>
            <div class="kpi-card__label">Tin chờ duyệt</div>
        </a>
    </div>
    <div class="kpi-card">
        <a href="{{ route('admin.classes.index') }}">
            <div class="kpi-card__value">{{ $stats['classes'] }}</div>
            <div class="kpi-card__label">Lớp đang mở</div>
        </a>
    </div>
    <div class="kpi-card is-alert">
        <a href="{{ route('admin.registrations.index') }}">
            <div class="kpi-card__value">{{ $stats['registrations'] }}</div>
            <div class="kpi-card__label">Đăng ký mới</div>
        </a>
    </div>
    <div class="kpi-card is-alert">
        <a href="{{ route('admin.feedback.index') }}">
            <div class="kpi-card__value">{{ $stats['feedback'] }}</div>
            <div class="kpi-card__label">Góp ý mới</div>
        </a>
    </div>
</div>

<div class="card card-panel">
    <div class="card-header">Bắt đầu nhanh</div>
    <div class="card-body">
        <div class="quick-grid">
            <a class="quick-card" href="{{ route('admin.posts.create') }}">
                <div class="quick-card__title">Viết tin bài</div>
                <p class="quick-card__desc">Soạn tin / thông báo, gửi duyệt kiểu CMS.</p>
            </a>
            <a class="quick-card" href="{{ route('admin.courses.create') }}">
                <div class="quick-card__title">Thêm khóa học</div>
                <p class="quick-card__desc">Tạo khóa LMS, gắn giảng viên và bài học.</p>
            </a>
            <a class="quick-card" href="{{ route('admin.heritage.create') }}">
                <div class="quick-card__title">Thêm di tích</div>
                <p class="quick-card__desc">Bổ sung bài lịch sử địa phương.</p>
            </a>
            <a class="quick-card" href="{{ route('admin.settings.edit') }}">
                <div class="quick-card__title">Cấu hình website</div>
                <p class="quick-card__desc">Hero, slogan, hotline, địa chỉ công khai.</p>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-3">
        <div class="card card-panel h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tin chờ duyệt</span>
                <a href="{{ route('admin.news.index') }}" class="small">Xem tất cả</a>
            </div>
            <div class="card-body">
                <ul class="inbox-list">
                    @forelse($pendingPosts as $post)
                        <li>
                            <a href="{{ route('admin.posts.edit', $post) }}">{{ \Illuminate\Support\Str::limit($post->title, 48) }}</a>
                            <span class="inbox-list__meta">{{ $post->updated_at?->format('d/m H:i') }}</span>
                        </li>
                    @empty
                        <li class="empty-hint">Không có tin chờ duyệt.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card card-panel h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Đăng ký học mới</span>
                <a href="{{ route('admin.registrations.index') }}" class="small">Xem tất cả</a>
            </div>
            <div class="card-body">
                <ul class="inbox-list">
                    @forelse($newRegistrations as $reg)
                        <li>
                            <a href="{{ route('admin.registrations.edit', $reg) }}">{{ $reg->full_name }}</a>
                            <span class="inbox-list__meta">{{ $reg->created_at?->format('d/m H:i') }}</span>
                        </li>
                    @empty
                        <li class="empty-hint">Không có đăng ký mới.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card card-panel h-100 mb-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Góp ý mới</span>
                <a href="{{ route('admin.feedback.index') }}" class="small">Xem tất cả</a>
            </div>
            <div class="card-body">
                <ul class="inbox-list">
                    @forelse($newFeedback as $fb)
                        <li>
                            <a href="{{ route('admin.feedback.edit', $fb) }}">{{ \Illuminate\Support\Str::limit($fb->title, 48) }}</a>
                            <span class="inbox-list__meta">{{ $fb->created_at?->format('d/m H:i') }}</span>
                        </li>
                    @empty
                        <li class="empty-hint">Không có góp ý mới.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card card-panel mb-0">
            <div class="card-header">Tin bài cập nhật gần đây</div>
            <div class="card-body p-0">
                <table class="table table-sm table-data mb-0">
                    <thead><tr><th>Tiêu đề</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead>
                    <tbody>
                    @forelse($recentPosts as $post)
                        <tr onclick="window.location='{{ route('admin.posts.edit', $post) }}'">
                            <td>{{ \Illuminate\Support\Str::limit($post->title, 42) }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $post->status])</td>
                            <td>{{ $post->updated_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Chưa có tin.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-3">
        <div class="card card-panel mb-0">
            <div class="card-header">Đăng ký gần đây</div>
            <div class="card-body p-0">
                <table class="table table-sm table-data mb-0">
                    <thead><tr><th>Họ tên</th><th>Trạng thái</th><th>Ngày</th></tr></thead>
                    <tbody>
                    @forelse($recentRegistrations as $reg)
                        <tr onclick="window.location='{{ route('admin.registrations.edit', $reg) }}'">
                            <td>{{ $reg->full_name }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $reg->status])</td>
                            <td>{{ $reg->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Chưa có đăng ký.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
