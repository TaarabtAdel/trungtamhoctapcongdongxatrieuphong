<?php

/*
| Vai trò hệ thống (code-level). Thông tin xã / tên trung tâm chỉnh tại
| Quản trị → Cấu hình website (bảng site_settings).
*/

return [
    'roles' => ['admin', 'reviewer', 'teacher', 'student'],

    'role_labels' => [
        'admin' => 'Quản trị',
        'reviewer' => 'Biên tập / duyệt',
        'teacher' => 'Giáo viên',
        'student' => 'Học viên',
    ],

    /** Vai trò được vào /quan-tri (không gồm teacher/student). */
    'staff_roles' => ['admin', 'reviewer'],
];
