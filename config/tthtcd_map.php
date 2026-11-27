<?php

/**
 * Fallback tọa độ bản đồ thống kê khi site_settings chưa cấu hình.
 * Ưu tiên dữ liệu trong Quản trị → Cấu hình website (map_center_*, map_localities).
 */
return [
    'center' => [
        'lat' => 16.7815,
        'lng' => 107.1528,
        'zoom' => 12,
        'label' => 'Trung tâm / UBND',
    ],
    // key = tên địa bàn (thôn / tổ dân phố / khu phố…), value = lat/lng
    'villages' => [
        'Thôn Ái Tử' => ['lat' => 16.7920, 'lng' => 107.1380],
        'Thôn Bích La' => ['lat' => 16.7685, 'lng' => 107.1650],
        'Thôn Đại Hào' => ['lat' => 16.7750, 'lng' => 107.1420],
        'Thôn Phú Liêu' => ['lat' => 16.7880, 'lng' => 107.1700],
        'Thôn Trà Liên' => ['lat' => 16.7600, 'lng' => 107.1480],
        'Thôn Phước Mỹ' => ['lat' => 16.7980, 'lng' => 107.1550],
    ],
];
