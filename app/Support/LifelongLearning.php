<?php

namespace App\Support;

use App\Models\SiteSetting;

/**
 * Nội dung mô hình học tập suốt đời theo Chương trình QĐ 387/QĐ-TTg (2021–2030)
 * và Đề án QĐ 281/QĐ-TTg — dùng cho trang /hoc-tap-suot-doi và khối trang chủ.
 */
final class LifelongLearning
{
    /**
     * @return list<array{code: string, title: string, blurb: string, points: list<string>, goal_2025: string}>
     */
    public static function models(?SiteSetting $setting = null): array
    {
        $setting ??= SiteSetting::current();
        $locality = mb_strtolower($setting->localityLabel());
        $unit = mb_strtolower($setting->unitLabel());

        return [
            [
                'code' => '01',
                'title' => 'Gia đình học tập',
                'blurb' => 'Tế bào đầu tiên của xã hội học tập: mỗi nhà có thói quen đọc sách, tự học và cùng nhau nâng cao kỹ năng sống.',
                'points' => [
                    'Có góc học tập / tủ sách gia đình; khuyến khích đọc sách, báo, học liệu số.',
                    'Cha mẹ, ông bà nêu gương tự học; hỗ trợ con cháu học tập và hướng nghiệp.',
                    'Tham gia lớp kỹ năng số, nghề nghiệp, pháp luật, sức khỏe do Trung tâm tổ chức.',
                    'Chia sẻ kinh nghiệm sản xuất, làm ăn trong gia đình và với hàng xóm.',
                ],
                'goal_2025' => 'Mục tiêu Chương trình đến 2025: khoảng 70% gia đình được công nhận danh hiệu Gia đình học tập.',
            ],
            [
                'code' => '02',
                'title' => 'Dòng họ học tập',
                'blurb' => 'Phát huy truyền thống hiếu học: dòng họ nâng đỡ học bổng, khuyến tài và kết nối nghề nghiệp giữa các thế hệ.',
                'points' => [
                    'Xây dựng quỹ khuyến học – khuyến tài của dòng họ; hỗ trợ học sinh, sinh viên vượt khó.',
                    'Tổ chức ngày hội dòng họ, gặp mặt chia sẻ kinh nghiệm học tập và khởi nghiệp.',
                    'Ghi nhận, biểu dương người học giỏi, người truyền nghề trong dòng họ.',
                    'Lan tỏa mô hình học tập gắn với giữ gìn bản sắc, hương ước tốt đẹp.',
                ],
                'goal_2025' => 'Mục tiêu Chương trình đến 2025: khoảng 65% dòng họ đạt danh hiệu Dòng họ học tập.',
            ],
            [
                'code' => '03',
                'title' => 'Cộng đồng học tập',
                'blurb' => 'Mỗi '.$locality.' là một cộng đồng học tập: điểm học tập, câu lạc bộ, sinh hoạt chuyên đề gần dân.',
                'points' => [
                    'Thành lập / duy trì điểm học tập tại '.$locality.'; tổ chức chuyên đề theo nhu cầu “cần gì học nấy”.',
                    'Câu lạc bộ đọc sách, kỹ năng số, nông nghiệp, sức khỏe, pháp luật…',
                    'Phối hợp nhà văn hóa, trường học, đoàn thể để mở rộng cơ hội học tập.',
                    'Tuyên truyền, vận động hộ gia đình tham gia phong trào học tập suốt đời.',
                ],
                'goal_2025' => 'Mục tiêu Chương trình đến 2025: khoảng 65% cộng đồng ('.$locality.' / tổ dân phố…) đạt danh hiệu Cộng đồng học tập.',
            ],
            [
                'code' => '04',
                'title' => 'Đơn vị học tập',
                'blurb' => 'Cơ quan, trường học, doanh nghiệp, hợp tác xã trên địa bàn '.$unit.' tạo môi trường học thường xuyên cho cán bộ, người lao động.',
                'points' => [
                    'Kế hoạch bồi dưỡng, cập nhật kiến thức chuyên môn và kỹ năng số cho người lao động.',
                    'Khuyến khích tự học, học online, chia sẻ chuyên môn nội bộ.',
                    'Gắn kết với Trung tâm HTCĐ để mở lớp chuyên đề tại chỗ hoặc liên kết.',
                    'Đánh giá, công nhận đơn vị đạt tiêu chí học tập theo từng giai đoạn.',
                ],
                'goal_2025' => 'Mục tiêu Chương trình đến 2025: khoảng 80% tổ chức, cơ quan, trường, doanh nghiệp trên địa bàn cấp xã đạt danh hiệu Đơn vị học tập.',
            ],
            [
                'code' => '05',
                'title' => 'Công dân học tập',
                'blurb' => 'Mỗi người dân là chủ thể của việc học: chủ động học kỹ năng số, pháp luật, nghề nghiệp và học lại khi cuộc sống đòi hỏi.',
                'points' => [
                    'Tự học thường xuyên qua lớp Trung tâm, thư viện số, khóa học trực tuyến.',
                    'Áp dụng kiến thức vào sản xuất, dịch vụ công, chăm sóc sức khỏe gia đình.',
                    'Chia sẻ kinh nghiệm với cộng đồng; tham gia làm báo cáo viên, cộng tác viên khi có điều kiện.',
                    'Hướng tới danh hiệu Công dân học tập trong các mô hình gia đình / cộng đồng / đơn vị.',
                ],
                'goal_2025' => 'Mục tiêu đến 2025: ~40% người lao động trong các mô hình gia đình–dòng họ–cộng đồng và ~60% cán bộ trong đơn vị học tập đạt danh hiệu Công dân học tập.',
            ],
        ];
    }

    public static function intro(?SiteSetting $setting = null): string
    {
        $setting ??= SiteSetting::current();

        return 'Theo Chương trình “Đẩy mạnh phong trào học tập suốt đời trong gia đình, dòng họ, cộng đồng, đơn vị giai đoạn 2021–2030” (Quyết định 387/QĐ-TTg ngày 25/3/2022), '
            .$setting->center_name.' là thiết chế nòng cốt giúp người dân “cần gì học nấy”, học linh hoạt và lan tỏa năm mô hình học tập trên địa bàn '
            .mb_strtolower($setting->unitLabel()).' '.$setting->commune.'.';
    }

    public static function roleBlurb(?SiteSetting $setting = null): string
    {
        $setting ??= SiteSetting::current();

        return 'Trung tâm Học tập cộng đồng tổ chức lớp chuyên đề, kết nối thư viện số – khóa học trực tuyến, hỗ trợ đánh giá các mô hình học tập và biểu dương gương học tập tiêu biểu tại '
            .$setting->commune.'.';
    }
}
