<?php

return [
    [
        'title' => 'Học tập',
        'children' => [
            ['title' => 'Tổng quan', 'route' => 'student.dashboard', 'active' => ['student.dashboard']],
            ['title' => 'Khóa học của tôi', 'route' => 'student.learning', 'active' => ['student.learning', 'student.learn*']],
            ['title' => 'Lịch học', 'route' => 'student.schedule', 'active' => ['student.schedule']],
        ],
    ],
];
