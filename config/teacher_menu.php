<?php

return [
    [
        'title' => 'Giảng dạy',
        'children' => [
            ['title' => 'Tổng quan', 'route' => 'teacher.dashboard', 'active' => ['teacher.dashboard']],
            ['title' => 'Lịch học', 'route' => 'teacher.schedule', 'active' => ['teacher.schedule']],
            ['title' => 'Lớp học', 'route' => 'teacher.classes.index', 'active' => ['teacher.classes.*']],
            ['title' => 'Điểm danh', 'route' => 'teacher.attendance.index', 'active' => ['teacher.attendance.*']],
            ['title' => 'Học viên', 'route' => 'teacher.students.index', 'active' => ['teacher.students.*']],
            ['title' => 'Khóa học & bài giảng', 'route' => 'teacher.courses.index', 'active' => ['teacher.courses.*']],
            ['title' => 'Thống kê', 'route' => 'teacher.statistics', 'active' => ['teacher.statistics']],
        ],
    ],
];
