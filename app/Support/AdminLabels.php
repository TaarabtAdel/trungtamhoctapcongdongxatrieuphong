<?php

namespace App\Support;

use App\Models\CourseTaxonomy;
use Illuminate\Support\Facades\Schema;

final class AdminLabels
{
    /** @return array<string, string> */
    public static function learningModes(): array
    {
        return [
            'truc-tuyen' => 'Trực tuyến',
            'truc-tiep' => 'Trực tiếp',
            'ket-hop' => 'Kết hợp',
        ];
    }

    /** @return array<string, string> */
    public static function courseSources(): array
    {
        return [
            'noi-bo' => 'Nội bộ (đăng ký tại Trung tâm)',
            'ngoai' => 'Nguồn ngoài (đăng ký sang website khác)',
        ];
    }

    public static function courseSource(?string $key): string
    {
        return self::get(self::courseSources(), $key);
    }

    /** @return array<string, string> */
    public static function courseDeliveries(): array
    {
        return [
            'tu-hoc' => 'Tự học online (video / nội dung)',
            'xep-lop' => 'Đăng ký rồi xếp lớp',
        ];
    }

    public static function courseDelivery(?string $key): string
    {
        return self::get(self::courseDeliveries(), $key);
    }

    /** @return array<string, string> */
    public static function courseAccessModes(): array
    {
        return [
            'cong-khai' => 'Không cần đăng nhập',
            'can-dang-nhap' => 'Cần đăng nhập (tài khoản học viên)',
            'theo-lop' => 'Theo lớp (đã được xếp lớp)',
        ];
    }

    public static function courseAccess(?string $key): string
    {
        return self::get(self::courseAccessModes(), $key);
    }

    /**
     * Lĩnh vực khóa học: slug => nhãn (hiển thị / lưu DB).
     *
     * @return array<string, string>
     */
    public static function courseSubjectSlugs(): array
    {
        return self::taxonomySlugs(CourseTaxonomy::KIND_SUBJECT, [
            'giao-duc-nang-luc-so' => 'Giáo dục – Phát triển năng lực số',
            'cntt-ai' => 'CNTT - AI',
            'chinh-phu-so' => 'Chính phủ số - Chuyển đổi số',
            'giao-thong' => 'Giao thông',
            'phap-luat' => 'Pháp luật – Quản lý nhà nước',
            'nghe-thuat' => 'Nghệ thuật – Sáng tạo',
            'dang-quan-tam' => 'Đang quan tâm',
            'kinh-doanh' => 'Kinh doanh – Dịch vụ – Đời sống',
            'suc-khoe' => 'Sức khỏe – Thể chất',
        ]);
    }

    /**
     * Trình độ khóa học: slug => nhãn.
     *
     * @return array<string, string>
     */
    public static function courseLevelSlugs(): array
    {
        return self::taxonomySlugs(CourseTaxonomy::KIND_LEVEL, [
            'co-ban' => 'Cơ bản',
            'nhan-thuc' => 'Nhận thức',
            'chuyen-sau' => 'Chuyên sâu',
            'nang-cao' => 'Nâng cao',
        ]);
    }

    /**
     * @param  array<string, string>  $fallback
     * @return array<string, string>
     */
    private static function taxonomySlugs(string $kind, array $fallback): array
    {
        static $cache = [];
        if (isset($cache[$kind])) {
            return $cache[$kind];
        }

        try {
            if (Schema::hasTable('course_taxonomies')) {
                $rows = CourseTaxonomy::query()
                    ->ofKind($kind)
                    ->published()
                    ->ordered()
                    ->get(['slug', 'name']);
                if ($rows->isNotEmpty()) {
                    return $cache[$kind] = $rows->pluck('name', 'slug')->all();
                }
            }
        } catch (\Throwable) {
            // migrate chưa chạy / DB chưa sẵn
        }

        return $cache[$kind] = $fallback;
    }

    /** @return array<string, string> nhãn => nhãn (form admin/GV) */
    public static function courseSubjects(): array
    {
        $labels = array_values(self::courseSubjectSlugs());

        return array_combine($labels, $labels);
    }

    /** @return array<string, string> nhãn => nhãn */
    public static function courseLevels(): array
    {
        $labels = array_values(self::courseLevelSlugs());

        return array_combine($labels, $labels);
    }

    public static function courseSubjectSlug(?string $label): ?string
    {
        if ($label === null || $label === '') {
            return null;
        }
        $slug = array_search($label, self::courseSubjectSlugs(), true);

        return $slug === false ? null : $slug;
    }

    public static function courseLevelSlug(?string $label): ?string
    {
        if ($label === null || $label === '') {
            return null;
        }
        $slug = array_search($label, self::courseLevelSlugs(), true);

        return $slug === false ? null : $slug;
    }

    /** Nhận slug, id Richie hoặc nhãn → nhãn chuẩn. */
    public static function resolveCourseSubject(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }
        $slugs = self::courseSubjectSlugs();
        if (isset($slugs[$input])) {
            return $slugs[$input];
        }
        $byId = self::binhDanCategoryMaps()['subjects'][$input] ?? null;
        if ($byId) {
            return $byId;
        }
        if (in_array($input, $slugs, true)) {
            return $input;
        }

        return null;
    }

    public static function resolveCourseLevel(string $input): ?string
    {
        $input = trim($input);
        if ($input === '') {
            return null;
        }
        $slugs = self::courseLevelSlugs();
        if (isset($slugs[$input])) {
            return $slugs[$input];
        }
        $byId = self::binhDanCategoryMaps()['levels'][$input] ?? null;
        if ($byId) {
            return $byId;
        }
        if (in_array($input, $slugs, true)) {
            return $input;
        }

        return null;
    }

    /** Map ID category Richie → lĩnh vực / trình độ. @return array{subjects: array<string,string>, levels: array<string,string>} */
    public static function binhDanCategoryMaps(): array
    {
        return [
            'subjects' => [
                '569' => 'Giáo dục – Phát triển năng lực số',
                '376' => 'CNTT - AI',
                '433' => 'Chính phủ số - Chuyển đổi số',
                '378' => 'Giao thông',
                '560' => 'Pháp luật – Quản lý nhà nước',
                '567' => 'Nghệ thuật – Sáng tạo',
                '402' => 'Đang quan tâm',
                '562' => 'Kinh doanh – Dịch vụ – Đời sống',
                '564' => 'Sức khỏe – Thể chất',
            ],
            'levels' => [
                '97' => 'Cơ bản',
                '91' => 'Nhận thức',
                '99' => 'Chuyên sâu',
                '101' => 'Nâng cao',
            ],
        ];
    }

    /** @return array<string, string> */
    public static function eventKinds(): array
    {
        return [
            'lop-hoc' => 'Lớp học',
            'hoat-dong' => 'Hoạt động',
            'hoi-nghi' => 'Hội nghị',
            'tap-huan' => 'Tập huấn',
            'su-kien' => 'Sự kiện',
        ];
    }

    /** @return array<string, string> */
    public static function postKinds(): array
    {
        return [
            'tin-tuc' => 'Tin tức',
            'thong-bao' => 'Thông báo',
        ];
    }

    /** @return array<string, string> */
    public static function feedbackKinds(): array
    {
        return [
            'phan-anh' => 'Phản ánh',
            'gop-y' => 'Góp ý',
            'bao-cao-vien' => 'Đăng ký báo cáo viên',
            'cong-tac-vien' => 'Đăng ký cộng tác viên',
        ];
    }

    /** @return array<string, string> */
    public static function libraryTypes(): array
    {
        return [
            'ebook' => 'Sách điện tử',
            'video' => 'Video',
            'audio' => 'Audio',
            'infographic' => 'Infographic',
            'album' => 'Album',
            'guide' => 'Hướng dẫn',
        ];
    }

    /** @return array<string, string> */
    public static function classStatuses(): array
    {
        return [
            'sap-mo' => 'Sắp mở',
            'dang-hoc' => 'Đang học',
            'ket-thuc' => 'Kết thúc',
        ];
    }

    /** @return array<string, string> */
    public static function attendanceMarks(): array
    {
        return [
            'co-mat' => 'Có mặt',
            'vang' => 'Vắng',
            'muon' => 'Muộn',
        ];
    }

    public static function get(array $map, ?string $key, ?string $fallback = null): string
    {
        $key = trim((string) $key);
        if ($key === '') {
            return $fallback ?? '—';
        }

        return $map[$key] ?? ($fallback ?? $key);
    }

    public static function mode(?string $key): string
    {
        return self::get(self::learningModes(), $key);
    }

    public static function eventKind(?string $key): string
    {
        return self::get(self::eventKinds(), $key);
    }

    public static function postKind(?string $key): string
    {
        return self::get(self::postKinds(), $key);
    }

    public static function feedbackKind(?string $key): string
    {
        return self::get(self::feedbackKinds(), $key);
    }

    public static function libraryType(?string $key): string
    {
        return self::get(self::libraryTypes(), $key);
    }

    public static function classStatus(?string $key): string
    {
        return self::get(self::classStatuses(), $key);
    }
}
