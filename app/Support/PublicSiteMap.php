<?php

namespace App\Support;

/**
 * Bản đồ trang công khai ↔ nguồn dữ liệu / màn hình quản trị.
 */
final class PublicSiteMap
{
    /**
     * @return list<array{path:string,label:string,admin:?string,source:string,status:string,note:string}>
     */
    public static function items(): array
    {
        return [
            ['path' => '/', 'label' => 'Trang chủ', 'admin' => 'admin.settings.edit', 'source' => 'site_settings (hero) + tin/khóa/lịch/gallery…', 'status' => 'ok', 'note' => 'Hero/CTA/ảnh nền: Cấu hình → tab Hero'],
            ['path' => '/gioi-thieu', 'label' => 'Giới thiệu', 'admin' => 'admin.pages.index', 'source' => 'pages (key=about)', 'status' => 'ok', 'note' => 'CMS → Trang'],
            ['path' => '/to-chuc-nhan-su', 'label' => 'Tổ chức – nhân sự', 'admin' => 'admin.staff.index', 'source' => 'staff_members', 'status' => 'ok', 'note' => 'CRUD Quản trị → Tổ chức – nhân sự'],
            ['path' => '/ke-hoach', 'label' => 'Kế hoạch học tập', 'admin' => 'admin.plans.index', 'source' => 'study_plans (+ pages key=plan_intro)', 'status' => 'ok', 'note' => 'CRUD kế hoạch · intro tại CMS → Trang'],
            ['path' => '/tin-tuc', 'label' => 'Tin tức', 'admin' => 'admin.news.index', 'source' => 'posts (kind=tin-tuc) + post_categories', 'status' => 'ok', 'note' => 'Chi tiết /tin-tuc/{slug} · danh mục CMS'],
            ['path' => '/thong-bao', 'label' => 'Thông báo', 'admin' => 'admin.notices.index', 'source' => 'posts (kind=thong-bao) + post_categories', 'status' => 'ok', 'note' => 'Chi tiết /thong-bao/{slug}'],
            ['path' => '/khoa-hoc', 'label' => 'Khóa học', 'admin' => 'admin.courses.index', 'source' => 'courses', 'status' => 'ok', 'note' => 'Có trang chi tiết'],
            ['path' => '/lich', 'label' => 'Lịch hoạt động', 'admin' => 'admin.events.index', 'source' => 'calendar_events', 'status' => 'ok', 'note' => 'Danh sách theo ngày'],
            ['path' => '/van-ban', 'label' => 'Văn bản', 'admin' => 'admin.documents.index', 'source' => 'documents', 'status' => 'ok', 'note' => 'Có trang chi tiết + tải file'],
            ['path' => '/thu-vien', 'label' => 'Thư viện số', 'admin' => 'admin.library.index', 'source' => 'library_items', 'status' => 'ok', 'note' => 'Có trang chi tiết'],
            ['path' => '/hinh-anh-video', 'label' => 'Hình ảnh – video', 'admin' => 'admin.gallery.index', 'source' => 'gallery_items', 'status' => 'ok', 'note' => 'Upload trong quản trị'],
            ['path' => '/guong-hoc-tap', 'label' => 'Gương học tập', 'admin' => 'admin.exemplary.index', 'source' => 'exemplary_people', 'status' => 'ok', 'note' => 'Có trang chi tiết /guong-hoc-tap/{slug}'],
            ['path' => '/lich-su-dia-phuong', 'label' => 'Lịch sử địa phương', 'admin' => 'admin.heritage.index', 'source' => 'heritage_sites', 'status' => 'ok', 'note' => 'Có trang chi tiết'],
            ['path' => '/hoc-tap-suot-doi', 'label' => 'Học tập suốt đời', 'admin' => 'admin.pages.index', 'source' => 'pages (key=lifelong)', 'status' => 'ok', 'note' => 'CMS → Trang'],
            ['path' => '/lien-ket', 'label' => 'Liên kết nhanh', 'admin' => 'admin.pages.index', 'source' => 'pages (key=links)', 'status' => 'ok', 'note' => 'CMS → Trang'],
            ['path' => '/lien-he', 'label' => 'Liên hệ', 'admin' => 'admin.settings.edit', 'source' => 'site_settings (hotline/email/address)', 'status' => 'ok', 'note' => 'Thông tin liên hệ'],
            ['path' => '/dang-ky', 'label' => 'Đăng ký học', 'admin' => 'admin.registrations.index', 'source' => 'registrations', 'status' => 'ok', 'note' => 'Form công khai → hộp thư'],
            ['path' => '/khao-sat', 'label' => 'Khảo sát', 'admin' => 'admin.surveys.index', 'source' => 'survey_responses', 'status' => 'ok', 'note' => 'Form → hộp thư'],
            ['path' => '/gop-y', 'label' => 'Góp ý', 'admin' => 'admin.feedback.index', 'source' => 'feedback_messages', 'status' => 'ok', 'note' => 'Form → hộp thư'],
        ];
    }

    /** @return array<string, string> */
    public static function staffGroups(): array
    {
        return [
            'ban-giam-doc' => 'Ban Giám đốc',
            'can-bo' => 'Cán bộ',
            'bao-cao-vien' => 'Báo cáo viên',
        ];
    }
}
