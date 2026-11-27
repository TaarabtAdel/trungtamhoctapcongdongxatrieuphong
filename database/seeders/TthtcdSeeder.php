<?php

namespace Database\Seeders;

use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\HeritageSite;
use App\Models\MonthlyStat;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\ProgramGroup;
use App\Models\RolePermission;
use App\Support\AdminPermissions;
use App\Models\SiteSetting;
use App\Models\StaffMember;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TthtcdSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(['id' => 1], [
            'commune' => 'Triệu Phong',
            'unit_label' => 'Xã',
            'locality_label' => 'Thôn',
            'map_center_lat' => config('tthtcd_map.center.lat'),
            'map_center_lng' => config('tthtcd_map.center.lng'),
            'map_center_zoom' => config('tthtcd_map.center.zoom'),
            'map_localities' => collect(config('tthtcd_map.villages', []))
                ->map(fn ($coords, $name) => ['name' => $name, 'lat' => $coords['lat'], 'lng' => $coords['lng']])
                ->values()
                ->all(),
            'center_name' => 'Trung tâm Học tập cộng đồng xã Triệu Phong',
            'short_name' => 'TTHTCĐ Triệu Phong',
            'agency' => 'UBND xã Triệu Phong',
            'province' => 'Quảng Trị',
            'hero_title' => "Trung tâm Học tập cộng đồng\nxã Triệu Phong",
            'hero_subtitle' => 'Chương trình học tập, khóa học trực tuyến, lịch hoạt động, thư viện số và đăng ký lớp học cho người dân xã Triệu Phong.',
            'hero_eyebrow' => 'Cổng học tập cộng đồng · LMS',
            'hero_cta1_label' => 'Đăng ký nhu cầu học',
            'hero_cta1_url' => '/dang-ky',
            'hero_cta2_label' => 'Xem lịch học',
            'hero_cta2_url' => '/lich',
            'hero_show_search' => true,
            'hero_show_upcoming' => true,
            'slogan' => 'Học để phát triển bản thân và xây dựng quê hương',
            'footer_brand_kicker' => 'Trung tâm Học tập cộng đồng',
            'footer_credit' => null,
            'footer_show_sections' => true,
            'footer_show_learn' => true,
            'hotline' => '0233 386 1122',
            'email' => 'tthtcd.trieuphong@quangtri.gov.vn',
            'address' => '168 Lê Duẩn, Xã Triệu Phong, Tỉnh Quảng Trị',
            'seo_description' => 'Cổng thông tin và hệ thống quản lý học tập của Trung tâm HTCĐ xã Triệu Phong.',
            'hidden_sections' => [],
        ]);

        User::query()->updateOrCreate(['email' => 'admin@tthtcd.local'], [
            'name' => 'Admin', 'display_name' => 'Ban quản trị', 'password' => Hash::make('Tthtcd@2026'), 'role' => 'admin',
        ]);
        User::query()->updateOrCreate(['email' => 'reviewer@tthtcd.local'], [
            'name' => 'Reviewer', 'display_name' => 'Người duyệt nội dung', 'password' => Hash::make('Tthtcd@2026'), 'role' => 'reviewer',
        ]);

        foreach ([
            ['slug' => 'pho-cap', 'title' => 'Giáo dục – phổ cập, xóa mù chữ, ngoại ngữ', 'short_title' => 'Phổ cập', 'icon' => 'school', 'sort_order' => 1],
            ['slug' => 'ky-nang-so', 'title' => 'Chuyển đổi số – kỹ năng số', 'short_title' => 'Kỹ năng số', 'icon' => 'laptop', 'sort_order' => 2],
            ['slug' => 'kinh-te', 'title' => 'Kinh tế – nông nghiệp – nghề nghiệp', 'short_title' => 'Nông nghiệp', 'icon' => 'wheat', 'sort_order' => 3],
            ['slug' => 'suc-khoe', 'title' => 'Sức khỏe – đời sống – gia đình', 'short_title' => 'Sức khỏe', 'icon' => 'heart', 'sort_order' => 4],
            ['slug' => 'phap-luat', 'title' => 'Phổ biến, giáo dục pháp luật', 'short_title' => 'Pháp luật', 'icon' => 'scale', 'sort_order' => 5],
            ['slug' => 'van-hoa', 'title' => 'Văn hóa – khuyến học – xã hội học tập', 'short_title' => 'Khuyến học', 'icon' => 'award', 'sort_order' => 6],
        ] as $g) {
            ProgramGroup::query()->updateOrCreate(['slug' => $g['slug']], $g + ['description' => $g['title']]);
        }

        $teachers = [
            ['email' => 'teacher@tthtcd.local', 'name' => 'Lê Quang Huy', 'title' => 'Giáo viên Tin học', 'unit' => 'Trường THCS xã Triệu Phong', 'phone' => '0912 400 118', 'specialties' => ['Kỹ năng số', 'Thương mại điện tử']],
            ['email' => 'tvluc@tthtcd.local', 'name' => 'Trần Văn Lực', 'title' => 'Kỹ sư nông nghiệp', 'unit' => 'Tổ Khuyến nông xã', 'phone' => '0935 211 406', 'specialties' => ['Lúa hữu cơ', 'Chăn nuôi']],
            ['email' => 'ntthuha@tthtcd.local', 'name' => 'Nguyễn Thị Thu Hà', 'title' => 'Y sĩ đa khoa', 'unit' => 'Trạm Y tế xã Triệu Phong', 'phone' => '0905 377 920', 'specialties' => ['Sức khỏe cộng đồng', 'Kỹ năng gia đình']],
            ['email' => 'hmduc@tthtcd.local', 'name' => 'Hoàng Minh Đức', 'title' => 'Công chức Tư pháp – Hộ tịch', 'unit' => 'UBND xã Triệu Phong', 'phone' => '0914 820 335', 'specialties' => ['Pháp luật', 'Hòa giải']],
            ['email' => 'ptlananh@tthtcd.local', 'name' => 'Phan Thị Lan Anh', 'title' => 'Giáo viên Tiếng Anh', 'unit' => 'Trường THCS xã Triệu Phong', 'phone' => '0889 116 524', 'specialties' => ['Tiếng Anh giao tiếp']],
        ];
        foreach ($teachers as $t) {
            Teacher::query()->updateOrCreate(['email' => $t['email']], $t);
        }

        $t1 = Teacher::query()->where('email', 'teacher@tthtcd.local')->first();
        $t2 = Teacher::query()->where('email', 'tvluc@tthtcd.local')->first();
        $t3 = Teacher::query()->where('email', 'ntthuha@tthtcd.local')->first();
        $t4 = Teacher::query()->where('email', 'hmduc@tthtcd.local')->first();
        $t5 = Teacher::query()->where('email', 'ptlananh@tthtcd.local')->first();

        User::query()->updateOrCreate(['email' => 'teacher@tthtcd.local'], [
            'name' => 'Lê Quang Huy',
            'display_name' => 'Lê Quang Huy',
            'phone' => $t1?->phone,
            'password' => Hash::make('Tthtcd@2026'),
            'role' => 'teacher',
            'teacher_id' => $t1?->id,
        ]);

        $studentRows = [
            ['email' => 'student@tthtcd.local', 'name' => 'Nguyễn Thị Hoa', 'gender' => 'Nữ', 'birth_year' => 1978, 'village' => 'Thôn Ái Tử', 'phone' => '0987 111 222', 'occupation' => 'Nông dân'],
            ['email' => 'hv2@tthtcd.local', 'name' => 'Phạm Văn Hùng', 'gender' => 'Nam', 'birth_year' => 1988, 'village' => 'Thôn Bích La', 'phone' => '0977 333 444', 'occupation' => 'Thợ hồ'],
            ['email' => 'hv3@tthtcd.local', 'name' => 'Lê Thị Mai', 'gender' => 'Nữ', 'birth_year' => 1995, 'village' => 'Thôn Đại Hào', 'phone' => '0912 555 666', 'occupation' => 'Buôn bán'],
            ['email' => 'hv4@tthtcd.local', 'name' => 'Trần Văn Sơn', 'gender' => 'Nam', 'birth_year' => 1982, 'village' => 'Thôn Phú Liêu', 'phone' => '0903 777 888', 'occupation' => 'Nông dân'],
            ['email' => 'hv5@tthtcd.local', 'name' => 'Hoàng Thị Yến', 'gender' => 'Nữ', 'birth_year' => 2001, 'village' => 'Thôn Trà Liên', 'phone' => '0888 222 333', 'occupation' => 'Sinh viên'],
            ['email' => 'hv6@tthtcd.local', 'name' => 'Đỗ Văn Khoa', 'gender' => 'Nam', 'birth_year' => 1970, 'village' => 'Thôn Phước Mỹ', 'phone' => '0933 444 555', 'occupation' => 'Chăn nuôi'],
            ['email' => 'hv7@tthtcd.local', 'name' => 'Võ Thị Lan', 'gender' => 'Nữ', 'birth_year' => 1965, 'village' => 'Thôn Ái Tử', 'phone' => '0975 666 777', 'occupation' => 'Nội trợ'],
            ['email' => 'hv8@tthtcd.local', 'name' => 'Nguyễn Văn Đức', 'gender' => 'Nam', 'birth_year' => 1990, 'village' => 'Thôn Đại Hào', 'phone' => '0918 999 000', 'occupation' => 'Tài xế'],
        ];
        $studentIds = [];
        foreach ($studentRows as $i => $row) {
            $s = Student::query()->updateOrCreate(['email' => $row['email']], $row + [
                'joined_at' => now()->subMonths(8 - $i),
            ]);
            $studentIds[] = $s->id;
        }

        $sHoa = Student::query()->where('email', 'student@tthtcd.local')->first();
        User::query()->updateOrCreate(['email' => 'student@tthtcd.local'], [
            'name' => 'Nguyễn Thị Hoa',
            'display_name' => 'Nguyễn Thị Hoa',
            'phone' => $sHoa?->phone,
            'password' => Hash::make('Tthtcd@2026'),
            'role' => 'student',
            'student_id' => $sHoa?->id,
        ]);

        $gid = fn (string $slug) => ProgramGroup::query()->where('slug', $slug)->value('id');

        $courses = [
            [
                'slug' => 'ky-nang-so-co-ban',
                'program_group_id' => $gid('ky-nang-so'),
                'teacher_id' => $t1->id,
                'title' => 'Kỹ năng số cơ bản và an toàn thông tin',
                'mode' => 'ket-hop', 'level' => 'Cơ bản', 'hours' => 16,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Làm chủ điện thoại thông minh, cài đặt VNeID, nộp hồ sơ dịch vụ công và thanh toán QR an toàn.</p>',
                'objectives' => ['Sử dụng smartphone thành thạo', 'Khai thác dịch vụ công online', 'Nhận biết thủ đoạn lừa đảo'],
                'lessons' => [
                    [
                        'id' => 'l1', 'title' => 'Làm quen smartphone', 'type' => 'video', 'duration' => '14 phút',
                        'content' => 'Bài học mô phỏng: bật/tắt máy, kết nối Wi‑Fi, cài ứng dụng từ CH Play / App Store, tạo tài khoản email.',
                    ],
                    [
                        'id' => 'l2', 'title' => 'VNeID & dịch vụ công', 'type' => 'video', 'duration' => '18 phút',
                        'content' => 'Hướng dẫn đăng ký VNeID mức 2, đăng nhập cổng DVCQG và nộp hồ sơ dịch vụ công cơ bản.',
                    ],
                    [
                        'id' => 'l3', 'title' => 'Thanh toán QR an toàn', 'type' => 'document', 'duration' => '10 phút',
                        'content' => "1. Chỉ quét QR tại điểm bán uy tín.\n2. Kiểm tra tên người nhận trước khi xác nhận.\n3. Không chuyển khoản theo yêu cầu lạ qua Zalo/Facebook.\n4. Bật thông báo giao dịch ngân hàng.",
                    ],
                    [
                        'id' => 'l4', 'title' => 'Kiểm tra cuối khóa', 'type' => 'quiz', 'duration' => '15 phút',
                        'quiz' => [
                            ['q' => 'VNeID dùng để làm gì?', 'options' => ['Chơi game', 'Định danh điện tử và dịch vụ công', 'Mua sắm online', 'Xem phim'], 'answer' => 1],
                            ['q' => 'Khi nhận tin nhắn yêu cầu chuyển tiền gấp, bạn nên?', 'options' => ['Chuyển ngay', 'Gọi xác minh người thân / ngân hàng', 'Gửi OTP cho người gọi', 'Cài app lạ theo link'], 'answer' => 1],
                            ['q' => 'Trước khi quét QR thanh toán cần kiểm tra?', 'options' => ['Màu sắc mã QR', 'Tên người nhận / đơn vị', 'Độ sáng màn hình', 'Phiên bản Android'], 'answer' => 1],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'lua-huu-co',
                'program_group_id' => $gid('kinh-te'),
                'teacher_id' => $t2->id,
                'title' => 'Sản xuất lúa hữu cơ theo chuỗi giá trị',
                'mode' => 'truc-tiep', 'level' => 'Nâng cao', 'hours' => 20,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Quy trình canh tác lúa hữu cơ trên cánh đồng Triệu Phong: giống, phân bón hữu cơ, quản lý dịch hại và liên kết tiêu thụ.</p>',
                'objectives' => ['Canh tác hữu cơ đạt chuẩn', 'Ủ phân hữu cơ vi sinh', 'Ghi nhật ký đồng ruộng'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Chuẩn bị đất và chọn giống', 'type' => 'video', 'duration' => '22 phút'],
                    ['id' => 'l2', 'title' => 'Ủ phân hữu cơ từ rơm rạ', 'type' => 'document', 'duration' => '12 phút'],
                    ['id' => 'l3', 'title' => 'Quản lý dịch hại IPM', 'type' => 'video', 'duration' => '19 phút'],
                ],
            ],
            [
                'slug' => 'ban-nong-san-online',
                'program_group_id' => $gid('ky-nang-so'),
                'teacher_id' => $t1->id,
                'title' => 'Bán nông sản trên sàn thương mại điện tử',
                'mode' => 'truc-tuyen', 'level' => 'Cơ bản', 'hours' => 8,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Mở gian hàng, chụp ảnh sản phẩm bằng điện thoại, livestream và đóng gói giao hàng cho hộ sản xuất nhỏ.</p>',
                'objectives' => ['Đăng ký gian hàng', 'Chụp ảnh – viết mô tả', 'Đóng gói và giao hàng'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Tổng quan các sàn TMĐT', 'type' => 'video', 'duration' => '12 phút'],
                    ['id' => 'l2', 'title' => 'Chụp ảnh sản phẩm', 'type' => 'video', 'duration' => '16 phút'],
                    ['id' => 'l3', 'title' => 'Viết mô tả và định giá', 'type' => 'document', 'duration' => '9 phút'],
                ],
            ],
            [
                'slug' => 'suc-khoe-nguoi-cao-tuoi',
                'program_group_id' => $gid('suc-khoe'),
                'teacher_id' => $t3->id,
                'title' => 'Chăm sóc sức khỏe người cao tuổi tại nhà',
                'mode' => 'truc-tuyen', 'level' => 'Cơ bản', 'hours' => 6,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Theo dõi huyết áp, đường huyết, dinh dưỡng hợp lý và phòng té ngã cho người cao tuổi trong gia đình.</p>',
                'objectives' => ['Đo huyết áp đúng cách', 'Thực đơn phù hợp', 'Phòng té ngã'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Đo huyết áp tại nhà', 'type' => 'video', 'duration' => '11 phút'],
                    ['id' => 'l2', 'title' => 'Dinh dưỡng người cao tuổi', 'type' => 'document', 'duration' => '7 phút'],
                ],
            ],
            [
                'slug' => 'phap-luat-dat-dai',
                'program_group_id' => $gid('phap-luat'),
                'teacher_id' => $t4->id,
                'title' => 'Pháp luật đất đai và hòa giải ở cơ sở',
                'mode' => 'ket-hop', 'level' => 'Cơ bản', 'hours' => 8,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Những điểm mới của Luật Đất đai, thủ tục cấp giấy chứng nhận và kỹ năng hòa giải tranh chấp tại thôn.</p>',
                'objectives' => ['Quyền và nghĩa vụ sử dụng đất', 'Thủ tục đất đai thường gặp', 'Hòa giải ở cơ sở'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Điểm mới Luật Đất đai', 'type' => 'video', 'duration' => '25 phút'],
                    ['id' => 'l2', 'title' => 'Tách thửa, chuyển nhượng', 'type' => 'document', 'duration' => '10 phút'],
                ],
            ],
            [
                'slug' => 'tieng-anh-giao-tiep',
                'program_group_id' => $gid('pho-cap'),
                'teacher_id' => $t5->id,
                'title' => 'Tiếng Anh giao tiếp cơ bản',
                'mode' => 'truc-tiep', 'level' => 'Cơ bản', 'hours' => 30,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Chào hỏi, giới thiệu bản thân, hỏi đường và giao tiếp mua bán đơn giản cho thanh thiếu niên và người lớn.</p>',
                'objectives' => ['Giao tiếp tình huống hằng ngày', 'Phát âm cơ bản', 'Giới thiệu quê hương bằng tiếng Anh'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Greetings – Chào hỏi', 'type' => 'video', 'duration' => '15 phút'],
                    ['id' => 'l2', 'title' => 'Giới thiệu bản thân', 'type' => 'video', 'duration' => '17 phút'],
                    ['id' => 'l3', 'title' => 'Từ vựng quê hương', 'type' => 'document', 'duration' => '6 phút'],
                ],
            ],
            [
                'slug' => 'chan-nuoi-an-toan',
                'program_group_id' => $gid('kinh-te'),
                'teacher_id' => $t2->id,
                'title' => 'Chăn nuôi an toàn sinh học',
                'mode' => 'truc-tiep', 'level' => 'Cơ bản', 'hours' => 10,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Chuồng trại, tiêm phòng, đệm lót sinh học và phòng chống dịch bệnh trên gia súc, gia cầm.</p>',
                'objectives' => ['Chuồng trại hợp vệ sinh', 'Lịch tiêm phòng', 'Đệm lót sinh học'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Chuồng trại và đệm lót', 'type' => 'video', 'duration' => '20 phút'],
                    ['id' => 'l2', 'title' => 'Lịch tiêm phòng gia cầm', 'type' => 'document', 'duration' => '5 phút'],
                ],
            ],
            [
                'slug' => 'dong-hanh-con-hoc',
                'program_group_id' => $gid('van-hoa'),
                'teacher_id' => $t3->id,
                'title' => 'Đồng hành cùng con học tập',
                'mode' => 'truc-tuyen', 'level' => 'Cơ bản', 'hours' => 5,
                'cover' => 'placeholders/course-cover-800x450.jpg',
                'summary' => '<p>Kỹ năng làm cha mẹ: xây dựng góc học tập, nuôi dưỡng thói quen đọc sách và an toàn cho con trên mạng.</p>',
                'objectives' => ['Tạo góc học tập tại nhà', 'Thói quen đọc sách', 'Quản lý thời gian dùng thiết bị'],
                'lessons' => [
                    ['id' => 'l1', 'title' => 'Góc học tập trong gia đình', 'type' => 'video', 'duration' => '10 phút'],
                    ['id' => 'l2', 'title' => 'Cùng con đọc sách mỗi tối', 'type' => 'document', 'duration' => '6 phút'],
                ],
            ],
        ];

        $courseModels = [];
        foreach ($courses as $c) {
            $courseModels[$c['slug']] = Course::query()->updateOrCreate(
                ['slug' => $c['slug']],
                $c + ['published' => true]
            );
        }

        ClassRoom::query()->updateOrCreate(['code' => 'KNSo-01'], [
            'course_id' => $courseModels['ky-nang-so-co-ban']->id,
            'teacher_id' => $t1->id,
            'name' => 'Lớp kỹ năng số đợt 1/2026',
            'mode' => 'ket-hop',
            'location' => 'Phòng máy Trường THCS Triệu Phong',
            'online_link' => 'https://meet.google.com/demo-tthtcd',
            'weekdays' => [2, 4],
            'start_time' => '19:00',
            'end_time' => '21:00',
            'start_date' => now()->subWeeks(2)->toDateString(),
            'end_date' => now()->addWeeks(6)->toDateString(),
            'capacity' => 30,
            'student_ids' => array_slice($studentIds, 0, 5),
            'status' => 'dang-hoc',
        ]);
        ClassRoom::query()->updateOrCreate(['code' => 'LUA-02'], [
            'course_id' => $courseModels['lua-huu-co']->id,
            'teacher_id' => $t2->id,
            'name' => 'Lớp lúa hữu cơ vụ Đông Xuân',
            'mode' => 'truc-tiep',
            'location' => 'Hội trường UBND xã / cánh đồng mẫu',
            'weekdays' => [3, 6],
            'start_time' => '07:30',
            'end_time' => '11:00',
            'start_date' => now()->subWeek()->toDateString(),
            'end_date' => now()->addWeeks(5)->toDateString(),
            'capacity' => 40,
            'student_ids' => array_slice($studentIds, 2, 4),
            'status' => 'dang-hoc',
        ]);
        ClassRoom::query()->updateOrCreate(['code' => 'TA-01'], [
            'course_id' => $courseModels['tieng-anh-giao-tiep']->id,
            'teacher_id' => $t5->id,
            'name' => 'Lớp tiếng Anh giao tiếp buổi tối',
            'mode' => 'truc-tiep',
            'location' => 'Phòng học Nhà văn hóa xã',
            'weekdays' => [1, 3, 5],
            'start_time' => '18:30',
            'end_time' => '20:00',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addWeeks(12)->toDateString(),
            'capacity' => 25,
            'student_ids' => array_slice($studentIds, 4, 3),
            'status' => 'sap-mo',
        ]);

        $classKnso = ClassRoom::query()->where('code', 'KNSo-01')->first();
        if ($classKnso) {
            $attStudents = array_slice($studentIds, 0, 5);
            foreach ([-14, -7, 0, 7, 14] as $offset) {
                $date = now()->addDays($offset)->toDateString();
                $attendance = [];
                if ($offset <= 0) {
                    foreach ($attStudents as $sid) {
                        $attendance[$sid] = $sid === ($sHoa?->id) ? 'co-mat' : (fake()->randomElement(['co-mat', 'co-mat', 'muon', 'vang']));
                    }
                }
                ClassSession::query()->updateOrCreate(
                    ['class_id' => $classKnso->id, 'session_date' => $date],
                    [
                        'topic' => $offset <= 0 ? 'Buổi thực hành kỹ năng số' : 'Buổi học sắp tới',
                        'attendance' => $attendance ?: null,
                    ]
                );
            }
        }

        $courseKnso = $courseModels['ky-nang-so-co-ban'] ?? null;
        $courseTmdt = $courseModels['ban-nong-san-online'] ?? null;
        $courseSk = $courseModels['suc-khoe-nguoi-cao-tuoi'] ?? null;
        if ($sHoa && $courseKnso) {
            CourseProgress::query()->updateOrCreate(
                ['student_id' => $sHoa->id, 'course_id' => $courseKnso->id],
                [
                    'enrolled_at' => now()->subWeeks(3),
                    'completed_lessons' => ['l1', 'l2'],
                    'scores' => [],
                    'last_lesson_id' => 'l2',
                    'last_access' => now()->subDay(),
                ]
            );
        }
        if ($sHoa && $courseTmdt) {
            CourseProgress::query()->updateOrCreate(
                ['student_id' => $sHoa->id, 'course_id' => $courseTmdt->id],
                [
                    'enrolled_at' => now()->subWeeks(2),
                    'completed_lessons' => ['l1'],
                    'scores' => [],
                    'last_lesson_id' => 'l1',
                    'last_access' => now()->subDays(3),
                ]
            );
        }
        if ($sHoa && $courseSk) {
            CourseProgress::query()->updateOrCreate(
                ['student_id' => $sHoa->id, 'course_id' => $courseSk->id],
                [
                    'enrolled_at' => now()->subMonth(),
                    'completed_lessons' => ['l1', 'l2'],
                    'scores' => ['l1' => 100],
                    'last_lesson_id' => 'l2',
                    'last_access' => now()->subWeek(),
                ]
            );
        }

        $postsPath = database_path('seeders/data/posts_trieu_phong.json');
        $posts = is_file($postsPath)
            ? json_decode(file_get_contents($postsPath), true) ?: []
            : [];

        foreach ($posts as $p) {
            unset($p['source_url']);
            $p['featured'] = (bool) ($p['featured'] ?? false);
            Post::query()->updateOrCreate(['slug' => $p['slug']], $p);
        }

        $this->syncPostCategories();
        $this->syncReviewerPostPermissions();
        $heritagePath = database_path('seeders/data/heritage_trieu_phong.json');
        if (is_file($heritagePath)) {
            foreach (json_decode(file_get_contents($heritagePath), true) as $row) {
                HeritageSite::query()->updateOrCreate(['code' => $row['code']], [
                    'name' => $row['name'],
                    'location' => $row['location'] ?? null,
                    'rank' => $row['rank'] ?? null,
                    'kind' => $row['kind'] ?? null,
                    'decision' => $row['decision'] ?? null,
                    'cover_image' => $row['cover_image'] ?? null,
                    'managed_by' => $row['managed_by'] ?? null,
                    'sort_order' => (int) ($row['sort_order'] ?? 0),
                    'summary' => $row['summary'] ?? null,
                    'note' => $row['note'] ?? null,
                    'article' => array_map(fn ($para) => '<p>'.e($para).'</p>', $row['article'] ?? []),
                    'visit_tips' => $row['visit_tips'] ?? [],
                ]);
            }
        }

        foreach ([
            ['name' => 'Đào Thị Minh Hồng', 'position' => 'Giám đốc', 'duty' => 'Phó Chủ tịch Ủy ban nhân dân xã', 'group_key' => 'ban-giam-doc', 'sort_order' => 1],
            ['name' => 'Đoàn Ngọc Lâm', 'position' => 'Phó Giám đốc', 'duty' => 'Phó Trưởng phòng Văn hóa - Xã hội xã', 'group_key' => 'ban-giam-doc', 'sort_order' => 2],
            ['name' => 'Vũ Bình', 'position' => 'Phó Giám đốc', 'duty' => 'Hiệu trưởng Trường Trung học cơ sở Nguyễn Bỉnh Khiêm', 'group_key' => 'ban-giam-doc', 'sort_order' => 3],
            ['name' => 'Nguyễn Thị Thủy', 'position' => 'Thành viên', 'duty' => 'Chuyên viên Phòng Văn hóa - Xã hội xã', 'group_key' => 'can-bo', 'sort_order' => 1],
            ['name' => 'Nguyễn Thị Huế', 'position' => 'Thành viên', 'duty' => 'Chuyên viên Phòng Văn hóa - Xã hội xã', 'group_key' => 'can-bo', 'sort_order' => 2],
        ] as $m) {
            StaffMember::query()->updateOrCreate(['name' => $m['name'], 'group_key' => $m['group_key']], $m);
        }

        foreach (range(0, 5) as $i) {
            $month = now()->subMonths(5 - $i)->format('Y-m');
            MonthlyStat::query()->updateOrCreate(['month' => $month], [
                'visits' => 1200 + $i * 180, 'learns' => 420 + $i * 65,
            ]);
        }
    }

    private function syncPostCategories(): void
    {
        $pairs = Post::query()
            ->select('kind', 'category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->get();

        $sort = ['tin-tuc' => 0, 'thong-bao' => 0];
        foreach ($pairs as $row) {
            $kind = in_array($row->kind, ['tin-tuc', 'thong-bao'], true) ? $row->kind : 'tin-tuc';
            $name = trim((string) $row->category);
            if ($name === '') {
                continue;
            }

            $cat = PostCategory::query()->firstOrCreate(
                ['kind' => $kind, 'name' => $name],
                [
                    'sort_order' => $sort[$kind] ?? 0,
                    'published' => true,
                ]
            );
            $sort[$kind] = ($sort[$kind] ?? 0) + 10;

            Post::query()
                ->where('kind', $kind)
                ->where('category', $name)
                ->where(function ($q) use ($cat) {
                    $q->whereNull('post_category_id')->orWhere('post_category_id', '!=', $cat->id);
                })
                ->update(['post_category_id' => $cat->id]);
        }
    }

    private function syncReviewerPostPermissions(): void
    {
        RolePermission::query()->where('permission_key', 'admin.posts.index')->delete();
        foreach (['admin.news.index', 'admin.notices.index', 'admin.post-categories.index'] as $key) {
            RolePermission::query()->firstOrCreate([
                'role' => 'reviewer',
                'permission_key' => $key,
            ]);
        }
        AdminPermissions::forgetCache('reviewer');
    }
}
