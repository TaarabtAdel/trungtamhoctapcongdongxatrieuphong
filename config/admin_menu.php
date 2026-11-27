<?php

/**
 * Menu sidebar quản trị — nhóm theo nghiệp vụ (dễ clone / mở rộng).
 * route: tên route; active: mẫu routeIs.
 */
return [
    [
        'title' => 'Tổng quan',
        'children' => [
            ['title' => 'Bảng điều khiển', 'route' => 'admin.dashboard', 'active' => ['admin.dashboard']],
            ['title' => 'Thống kê', 'route' => 'admin.statistics.index', 'active' => ['admin.statistics.*']],
        ],
    ],
    [
        'title' => 'LMS',
        'children' => [
            ['title' => 'Khóa học', 'route' => 'admin.courses.index', 'active' => ['admin.courses.*']],
            ['title' => 'Phân loại khóa học', 'route' => 'admin.course-taxonomies.index', 'active' => ['admin.course-taxonomies.*', 'admin.program-groups.*']],
            ['title' => 'Lớp học', 'route' => 'admin.classes.index', 'active' => ['admin.classes.*']],
            ['title' => 'Đăng ký học', 'route' => 'admin.registrations.index', 'active' => ['admin.registrations.*']],
            ['title' => 'Điểm danh', 'route' => 'admin.sessions.index', 'active' => ['admin.sessions.*']],
            ['title' => 'Giáo viên', 'route' => 'admin.teachers.index', 'active' => ['admin.teachers.*']],
            ['title' => 'Học viên', 'route' => 'admin.students.index', 'active' => ['admin.students.*']],
        ],
    ],
    [
        'title' => 'CMS',
        'children' => [
            ['title' => 'Tin tức', 'route' => 'admin.news.index', 'active' => ['admin.news.*'], 'kind' => 'tin-tuc'],
            ['title' => 'Thông báo', 'route' => 'admin.notices.index', 'active' => ['admin.notices.*'], 'kind' => 'thong-bao'],
            ['title' => 'Danh mục tin', 'route' => 'admin.post-categories.index', 'active' => ['admin.post-categories.*']],
            ['title' => 'Trang', 'route' => 'admin.pages.index', 'active' => ['admin.pages.*']],
            ['title' => 'Kế hoạch học tập', 'route' => 'admin.plans.index', 'active' => ['admin.plans.*']],
            ['title' => 'Văn bản – tài liệu', 'route' => 'admin.documents.index', 'active' => ['admin.documents.*']],
            ['title' => 'Thư viện số', 'route' => 'admin.library.index', 'active' => ['admin.library.*']],
            ['title' => 'Danh mục thư viện', 'route' => 'admin.library-categories.index', 'active' => ['admin.library-categories.*']],
            ['title' => 'Lịch hoạt động', 'route' => 'admin.events.index', 'active' => ['admin.events.*']],
            ['title' => 'Hình ảnh – video', 'route' => 'admin.gallery.index', 'active' => ['admin.gallery.*']],
            ['title' => 'Di tích lịch sử', 'route' => 'admin.heritage.index', 'active' => ['admin.heritage.*']],
            ['title' => 'Gương học tập', 'route' => 'admin.exemplary.index', 'active' => ['admin.exemplary.*']],
            ['title' => 'Tổ chức – nhân sự', 'route' => 'admin.staff.index', 'active' => ['admin.staff.*']],
        ],
    ],
    [
        'title' => 'Hộp thư',
        'children' => [
            ['title' => 'Khảo sát nhu cầu', 'route' => 'admin.surveys.index', 'active' => ['admin.surveys.*']],
            ['title' => 'Phản ánh – góp ý', 'route' => 'admin.feedback.index', 'active' => ['admin.feedback.*']],
        ],
    ],
    [
        'title' => 'Hệ thống',
        'children' => [
            ['title' => 'Cấu hình website', 'route' => 'admin.settings.edit', 'active' => ['admin.settings.*']],
            ['title' => 'Phân quyền', 'route' => 'admin.permissions.edit', 'active' => ['admin.permissions.*'], 'roles' => ['admin']],
            ['title' => 'Backup CSDL', 'route' => 'admin.backups.index', 'active' => ['admin.backups.*'], 'roles' => ['admin']],
            ['title' => 'Người dùng', 'route' => 'admin.users.index', 'active' => ['admin.users.*']],
        ],
    ],
];
