<?php

namespace App\Models;

use App\Support\MediaUpload;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'commune',
        'center_name',
        'short_name',
        'agency',
        'logo',
        'favicon',
        'province',
        'unit_label',
        'locality_label',
        'map_center_lat',
        'map_center_lng',
        'map_center_zoom',
        'map_localities',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'hero_eyebrow',
        'hero_cta1_label',
        'hero_cta1_url',
        'hero_cta2_label',
        'hero_cta2_url',
        'hero_show_search',
        'hero_show_upcoming',
        'slogan',
        'footer_brand_kicker',
        'footer_note',
        'footer_copyright',
        'footer_credit',
        'footer_show_sections',
        'footer_show_learn',
        'footer_learn_links',
        'visit_base',
        'hotline',
        'email',
        'address',
        'seo_description',
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'mail_notify_account',
        'mail_notify_enrollment',
        'recaptcha_enabled',
        'recaptcha_site_key',
        'recaptcha_secret_key',
        'about_html',
        'plan_html',
        'lifelong_html',
        'quick_links',
        'hidden_sections',
    ];

    protected $casts = [
        'hidden_sections' => 'array',
        'quick_links' => 'array',
        'footer_learn_links' => 'array',
        'map_localities' => 'array',
        'map_center_lat' => 'float',
        'map_center_lng' => 'float',
        'map_center_zoom' => 'integer',
        'hero_show_search' => 'boolean',
        'hero_show_upcoming' => 'boolean',
        'footer_show_sections' => 'boolean',
        'footer_show_learn' => 'boolean',
        'visit_base' => 'integer',
        'mail_port' => 'integer',
        'mail_notify_account' => 'boolean',
        'mail_notify_enrollment' => 'boolean',
        'recaptcha_enabled' => 'boolean',
    ];

    protected $hidden = [
        'mail_password',
        'recaptcha_secret_key',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'commune' => 'Triệu Phong',
            'center_name' => 'Trung tâm Học tập cộng đồng xã Triệu Phong',
            'short_name' => 'TTHTCĐ Triệu Phong',
            'agency' => 'UBND xã Triệu Phong',
            'province' => 'Quảng Trị',
            'unit_label' => 'Xã',
            'locality_label' => 'Thôn',
            'hero_title' => "Trung tâm HTCĐ\nTriệu Phong",
            'hero_subtitle' => 'Trung tâm Học tập cộng đồng xã Triệu Phong',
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
            'hotline' => '0233 000 000',
            'email' => 'tthtcd@quangtri.gov.vn',
            'address' => '168 Lê Duẩn, Xã Triệu Phong, Tỉnh Quảng Trị',
            'hidden_sections' => [],
        ]);
    }

    /** Nhãn cấp đơn vị chính: Xã / Phường / Thị trấn… */
    public function unitLabel(): string
    {
        $label = trim((string) $this->unit_label);

        return $label !== '' ? $label : 'Xã';
    }

    /** Nhãn địa bàn nhỏ: Thôn / Tổ dân phố / Khu phố / Ấp… */
    public function localityLabel(): string
    {
        $label = trim((string) $this->locality_label);

        return $label !== '' ? $label : 'Thôn';
    }

    /** Ví dụ: "xã Triệu Phong" / "phường Đông Hà". */
    public function unitTitle(): string
    {
        return mb_strtolower($this->unitLabel()).' '.$this->commune;
    }

    /**
     * @return array{lat: float, lng: float, zoom: int, label: string}
     */
    public function mapCenter(): array
    {
        $cfg = config('tthtcd_map.center', []);

        return [
            'lat' => (float) ($this->map_center_lat ?? $cfg['lat'] ?? 16.7815),
            'lng' => (float) ($this->map_center_lng ?? $cfg['lng'] ?? 107.1528),
            'zoom' => (int) ($this->map_center_zoom ?? $cfg['zoom'] ?? 12),
            'label' => filled($this->agency) ? (string) $this->agency : (string) ($cfg['label'] ?? $this->center_name),
        ];
    }

    /**
     * @return array<int, array{name: string, lat: float, lng: float}>
     */
    public function mapLocalities(): array
    {
        $rows = $this->map_localities;
        if (is_array($rows) && $rows !== []) {
            return collect($rows)
                ->filter(fn ($r) => filled($r['name'] ?? null) && isset($r['lat'], $r['lng']))
                ->map(fn ($r) => [
                    'name' => (string) $r['name'],
                    'lat' => (float) $r['lat'],
                    'lng' => (float) $r['lng'],
                ])
                ->values()
                ->all();
        }

        $fallback = [];
        foreach (config('tthtcd_map.villages', []) as $name => $coords) {
            $fallback[] = [
                'name' => (string) $name,
                'lat' => (float) $coords['lat'],
                'lng' => (float) $coords['lng'],
            ];
        }

        return $fallback;
    }

    public function mapLocalitiesText(): string
    {
        return collect($this->mapLocalities())
            ->map(fn ($r) => $r['name'].'|'.$r['lat'].'|'.$r['lng'])
            ->implode("\n");
    }

    /**
     * @return array<int, array{name: string, lat: float, lng: float}>
     */
    public static function parseMapLocalitiesText(string $raw): array
    {
        $rows = [];
        foreach (preg_split("/\r\n|\n|\r/", $raw) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) < 3 || $parts[0] === '' || ! is_numeric($parts[1]) || ! is_numeric($parts[2])) {
                continue;
            }
            $rows[] = [
                'name' => $parts[0],
                'lat' => (float) $parts[1],
                'lng' => (float) $parts[2],
            ];
        }

        return $rows;
    }

    public function shortMark(int $length = 2): string
    {
        $name = preg_replace('/\s+/', '', (string) $this->short_name) ?: 'QT';

        return mb_strtoupper(mb_substr($name, 0, $length)) ?: 'QT';
    }

    public function heroImageUrl(): string
    {
        return MediaUpload::url($this->hero_image) ?: asset('storage/placeholders/hero-1920x900.jpg');
    }

    public function logoUrl(): ?string
    {
        return MediaUpload::url($this->logo);
    }

    public function hasCustomLogo(): bool
    {
        return filled($this->logo);
    }

    public function faviconUrl(): ?string
    {
        return MediaUpload::url($this->favicon);
    }

    public function hasCustomFavicon(): bool
    {
        return filled($this->favicon);
    }

    /** Apple touch / fallback icon: ưu tiên favicon PNG, rồi logo. */
    public function appleTouchIconUrl(): ?string
    {
        if ($this->favicon) {
            $ext = strtolower(pathinfo($this->favicon, PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                return $this->faviconUrl();
            }
        }

        return $this->logoUrl();
    }

    public function resolveUrl(?string $url, string $fallbackRoute): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return route($fallbackRoute);
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return url('/'.ltrim($url, '/'));
    }

    public function footerCopyrightLine(): string
    {
        $raw = trim((string) $this->footer_copyright);
        if ($raw === '') {
            return '© '.date('Y').' '.$this->center_name.'. Cơ quan chủ quản: '.$this->agency.'.';
        }

        return strtr($raw, [
            '{year}' => date('Y'),
            '{center}' => (string) $this->center_name,
            '{agency}' => (string) $this->agency,
            '{commune}' => (string) $this->commune,
            '{unit}' => $this->unitLabel(),
            '{locality}' => $this->localityLabel(),
        ]);
    }

    public function defaultLearnLinks(): array
    {
        return [
            ['title' => 'Danh mục khóa học', 'url' => route('courses.index')],
            ['title' => 'Đăng nhập học viên, giáo viên', 'url' => route('login')],
            ['title' => 'Văn bản – hướng dẫn', 'url' => route('documents.public')],
        ];
    }
}
