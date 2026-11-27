<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Support\AdminLabels;
use App\Support\HtmlSanitizer;
use App\Support\Slugger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportBinhDanHocVuSoCoursesCommand extends Command
{
    protected $signature = 'tthtcd:import-bdhv-courses
                            {--replace : Soft-delete khóa học cũ rồi import mới}
                            {--meta-only : Chỉ cập nhật tên/mô tả/lĩnh vực/trình độ, không tải ảnh}
                            {--limit=0 : Giới hạn số khóa (0 = tất cả)}';

    protected $description = 'Import khóa học từ binhdanhocvuso.gov.vn (tên, ảnh, mô tả)';

    /** @var array<string, array{description:?string,syllabus:?string}> */
    private array $pageDescriptionCache = [];

    public function handle(): int
    {
        $this->info('Đang lấy danh sách khóa học từ Bình dân học vụ số…');

        $richie = $this->fetchRichieCourses();
        $edxByNumber = $this->fetchEdxByNumber();
        $this->info('Richie: '.count($richie).' · Open edX mô tả: '.count($edxByNumber));

        if ($this->option('replace')) {
            Course::query()->delete();
            $this->warn('Đã chuyển toàn bộ khóa học hiện tại vào thùng rác.');
        }

        $limit = (int) $this->option('limit');
        if ($limit > 0) {
            $richie = array_slice($richie, 0, $limit);
        }

        $ok = 0;
        $fail = 0;
        foreach ($richie as $row) {
            try {
                $this->importOne($row, $edxByNumber);
                $ok++;
                $this->line('✓ '.$row['title']);
            } catch (\Throwable $e) {
                $fail++;
                $this->error('✗ '.$row['title'].' — '.$e->getMessage());
            }
        }

        $this->info("Xong: {$ok} thành công, {$fail} lỗi.");

        return self::SUCCESS;
    }

    /** @return list<array<string, mixed>> */
    private function fetchRichieCourses(): array
    {
        $all = [];
        $offset = 0;
        $limit = 50;
        do {
            $res = Http::timeout(60)
                ->acceptJson()
                ->withHeaders(['User-Agent' => 'TTHTCD-Importer/1.0'])
                ->get('https://www.binhdanhocvuso.gov.vn/api/v1.0/courses/', [
                    'limit' => $limit,
                    'offset' => $offset,
                ]);
            $res->throw();
            $data = $res->json();
            $batch = $data['objects'] ?? [];
            $all = array_merge($all, $batch);
            $total = (int) ($data['meta']['total_count'] ?? count($all));
            $offset += $limit;
        } while ($offset < $total && $batch !== []);

        return $all;
    }

    /** @return array<string, array<string, mixed>> */
    private function fetchEdxByNumber(): array
    {
        $map = [];
        $page = 1;
        do {
            $res = Http::timeout(60)
                ->acceptJson()
                ->withHeaders(['User-Agent' => 'TTHTCD-Importer/1.0'])
                ->get('https://binhdanhocvuso.gov.vn/api/courses/v1/courses/', [
                    'page' => $page,
                    'page_size' => 50,
                ]);
            $res->throw();
            $data = $res->json();
            foreach ($data['results'] ?? [] as $row) {
                $number = trim((string) ($row['number'] ?? ''));
                if ($number !== '') {
                    $map[$number] = $row;
                    $map[Str::upper($number)] = $row;
                }
            }
            $next = data_get($data, 'pagination.next');
            $page++;
        } while ($next);

        return $map;
    }

    /** @param  array<string, mixed>  $row */
    /** @param  array<string, array<string, mixed>>  $edxByNumber */
    private function importOne(array $row, array $edxByNumber): void
    {
        $title = trim((string) ($row['title'] ?? ''));
        if ($title === '') {
            throw new \RuntimeException('Thiếu tiêu đề');
        }

        $code = trim((string) ($row['code'] ?? ''));
        $edx = null;
        if ($code !== '') {
            $edx = $edxByNumber[$code] ?? $edxByNumber[Str::upper($code)] ?? null;
        }

        $slugBase = $code !== ''
            ? 'bdhv-'.Str::slug($code, '-', 'vi')
            : 'bdhv-'.Str::slug(Str::limit($title, 60, ''), '-', 'vi');
        if ($slugBase === 'bdhv-' || $slugBase === 'bdhv') {
            $slugBase = 'bdhv-'.($row['id'] ?? Str::lower(Str::random(6)));
        }

        $existing = Course::withTrashed()
            ->where(function ($q) use ($slugBase, $title) {
                $q->where('slug', $slugBase)
                    ->orWhere('slug', 'like', $slugBase.'-%')
                    ->orWhere('title', $title);
            })
            ->orderByRaw("CASE WHEN slug = ? THEN 0 WHEN title = ? THEN 1 ELSE 2 END", [$slugBase, $title])
            ->first();

        if ($existing) {
            $slug = $existing->slug;
            if ($existing->trashed()) {
                $existing->restore();
            }
        } else {
            $slug = Slugger::unique($slugBase, Course::class, null, 'slug', 'bdhv');
        }

        $summary = $this->buildSummary($row, $edx);
        [$subject, $level] = $this->resolveSubjectAndLevel($row);
        $coverPath = $existing->cover ?? null;
        if (! $this->option('meta-only')) {
            $coverUrl = $this->pickCoverUrl($row, $edx);
            if ($coverUrl) {
                $coverPath = $this->storeCover($coverUrl, $slug) ?: $coverPath;
            }
        }

        $externalUrl = 'https://www.binhdanhocvuso.gov.vn'.($row['absolute_url'] ?? '/courses/');
        $payload = [
            'title' => $title,
            'slug' => $slug,
            'mode' => 'truc-tuyen',
            'source' => 'ngoai',
            'external_url' => $externalUrl,
            'subject' => $subject,
            'level' => $level ?: 'Cơ bản',
            'hours' => 0,
            'cover' => $coverPath,
            'summary' => $summary,
            'objectives' => array_values(array_filter([
                $code !== '' ? 'Mã khóa: '.$code : null,
                filled($row['organization_highlighted'] ?? null) ? 'Đơn vị: '.$row['organization_highlighted'] : null,
                $subject ? 'Lĩnh vực: '.$subject : null,
                $level ? 'Trình độ: '.$level : null,
                'Nguồn: Bình dân học vụ số',
            ])),
            'lessons' => $existing?->lessons ?: [],
            'published' => true,
        ];

        if ($existing) {
            $existing->update($payload);
        } else {
            Course::query()->create($payload);
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array{0:?string,1:?string}
     */
    private function resolveSubjectAndLevel(array $row): array
    {
        $maps = AdminLabels::binhDanCategoryMaps();
        $subject = null;
        $level = null;
        foreach ($row['categories'] ?? [] as $id) {
            $key = (string) $id;
            if ($subject === null && isset($maps['subjects'][$key])) {
                $subject = $maps['subjects'][$key];
            }
            if ($level === null && isset($maps['levels'][$key])) {
                $level = $maps['levels'][$key];
            }
        }

        return [$subject, $level];
    }

    /** @param  array<string, mixed>  $row */
    /** @param  ?array<string, mixed>  $edx */
    private function buildSummary(array $row, ?array $edx): string
    {
        $parts = [];
        $intro = trim(strip_tags((string) ($row['introduction'] ?? '')));
        $edxDesc = trim((string) ($edx['short_description'] ?? ''));
        $page = $this->fetchPageContent((string) ($row['absolute_url'] ?? ''));
        $pageHtml = $page['description'] ?? null;
        $pageSyllabus = $page['syllabus'] ?? null;
        $pageText = trim(strip_tags((string) $pageHtml));

        if ($pageHtml !== null && $pageText !== '' && mb_strlen($pageText) >= 40) {
            $parts[] = $pageHtml;
        } elseif ($intro !== '' && mb_strlen($intro) >= 40) {
            $parts[] = '<p>'.e($intro).'</p>';
        } elseif ($edxDesc !== '' && mb_strlen($edxDesc) >= 40) {
            $parts[] = '<p>'.nl2br(e($edxDesc)).'</p>';
        } elseif ($intro !== '') {
            $parts[] = '<p>'.e($intro).'</p>';
        } elseif ($edxDesc !== '') {
            $parts[] = '<p>'.nl2br(e($edxDesc)).'</p>';
        } elseif ($pageSyllabus) {
            $parts[] = $pageSyllabus;
        } else {
            $org = trim((string) ($row['organization_highlighted'] ?? ''));
            $code = trim((string) ($row['code'] ?? ''));
            $state = trim((string) data_get($row, 'state.text', ''));
            $bits = array_filter([
                $org !== '' ? 'Đơn vị đào tạo: '.$org : null,
                $code !== '' ? 'Mã khóa học: '.$code : null,
                $state !== '' ? 'Trạng thái: '.$state : null,
            ]);
            $parts[] = '<p>Khóa học trên nền tảng Bình dân học vụ số'
                .($bits ? ' — '.e(implode(' · ', $bits)) : '')
                .'.</p>';
        }

        $url = 'https://www.binhdanhocvuso.gov.vn'.($row['absolute_url'] ?? '/courses/');
        $parts[] = '<p><a href="'.e($url).'" target="_blank" rel="noopener">Xem trên binhdanhocvuso.gov.vn</a></p>';

        return implode("\n", $parts);
    }

    /**
     * @return array{description:?string,syllabus:?string}
     */
    private function fetchPageContent(string $absoluteUrl): array
    {
        $empty = ['description' => null, 'syllabus' => null];
        $path = trim($absoluteUrl);
        if ($path === '') {
            return $empty;
        }
        if (! str_starts_with($path, 'http')) {
            $path = 'https://www.binhdanhocvuso.gov.vn'.(str_starts_with($path, '/') ? $path : '/'.$path);
        }

        if (array_key_exists($path, $this->pageDescriptionCache)) {
            $cached = $this->pageDescriptionCache[$path];

            return is_array($cached) ? $cached : ['description' => $cached, 'syllabus' => null];
        }

        try {
            $res = Http::timeout(45)
                ->withHeaders([
                    'User-Agent' => 'TTHTCD-Importer/1.0',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->get($path);
            if (! $res->successful()) {
                return $this->pageDescriptionCache[$path] = $empty;
            }
            $html = $res->body();
        } catch (\Throwable) {
            return $this->pageDescriptionCache[$path] = $empty;
        }

        $descInner = $this->extractPropertyDescription($html);
        $description = null;
        if ($descInner !== null) {
            $clean = trim(HtmlSanitizer::clean($descInner));
            if ($clean !== '' && trim(strip_tags($clean)) !== '') {
                $description = $clean;
            }
        }

        $syllabus = $this->extractSyllabusHtml($html);

        return $this->pageDescriptionCache[$path] = [
            'description' => $description,
            'syllabus' => $syllabus,
        ];
    }

    private function extractPropertyDescription(string $html): ?string
    {
        $dom = new \DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (! $loaded) {
            return $this->extractPropertyDescriptionRegex($html);
        }

        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query('//*[@property="description"]');
        if ($nodes === false || $nodes->length === 0) {
            return $this->extractPropertyDescriptionRegex($html);
        }

        $node = $nodes->item(0);
        if (! $node) {
            return null;
        }

        $inner = '';
        foreach ($node->childNodes as $child) {
            $inner .= $dom->saveHTML($child);
        }

        return trim($inner) !== '' ? $inner : null;
    }

    private function extractPropertyDescriptionRegex(string $html): ?string
    {
        if (! preg_match('/<div[^>]*\bproperty=["\']description["\'][^>]*>(.*?)<\/div>/is', $html, $m)) {
            return null;
        }

        return trim($m[1]);
    }

    private function extractSyllabusHtml(string $html): ?string
    {
        $dom = new \DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $loaded = $dom->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (! $loaded) {
            return null;
        }

        $xpath = new \DOMXPath($dom);
        $titles = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' course-detail__title ')]");
        if ($titles === false) {
            return null;
        }

        foreach ($titles as $titleNode) {
            $label = trim(preg_replace('/\s+/u', ' ', $titleNode->textContent ?? ''));
            if ($label === '' || ! preg_match('/nội dung khóa học|giới thiệu/iu', $label)) {
                continue;
            }
            $parent = $titleNode->parentNode;
            if (! $parent) {
                continue;
            }
            $list = null;
            foreach ($parent->childNodes as $child) {
                if ($child instanceof \DOMElement && strtolower($child->tagName) === 'ul') {
                    $list = $child;
                    break;
                }
            }
            if (! $list) {
                continue;
            }
            $items = [];
            foreach ($list->getElementsByTagName('li') as $li) {
                $text = trim(preg_replace('/\s+/u', ' ', $li->textContent ?? ''));
                if ($text !== '') {
                    $items[] = $text;
                }
            }
            if ($items === []) {
                continue;
            }
            $lis = implode('', array_map(fn ($t) => '<li>'.e($t).'</li>', array_slice($items, 0, 20)));

            return '<p><strong>'.e($label).'</strong></p><ul>'.$lis.'</ul>';
        }

        return null;
    }

    /** @param  array<string, mixed>  $row */
    /** @param  ?array<string, mixed>  $edx */
    private function pickCoverUrl(array $row, ?array $edx): ?string
    {
        $srcset = (string) data_get($row, 'cover_image.srcset', '');
        if ($srcset !== '') {
            // lấy URL lớn nhất trong srcset
            $best = null;
            $bestW = 0;
            foreach (explode(',', $srcset) as $part) {
                $part = trim($part);
                if (preg_match('/^(\S+)\s+(\d+)w$/i', $part, $m)) {
                    $w = (int) $m[2];
                    if ($w >= $bestW) {
                        $bestW = $w;
                        $best = $this->absoluteMediaUrl($m[1]);
                    }
                }
            }
            if ($best) {
                return $best;
            }
        }

        $src = data_get($row, 'cover_image.src');
        if (filled($src)) {
            return $this->absoluteMediaUrl((string) $src);
        }

        $edxImg = data_get($edx, 'media.image.large')
            ?: data_get($edx, 'media.image.raw')
            ?: data_get($edx, 'media.course_image.uri');
        if (filled($edxImg)) {
            return $this->absoluteMediaUrl((string) $edxImg);
        }

        return null;
    }

    private function absoluteMediaUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return $url;
        }
        if (str_starts_with($url, '//')) {
            return 'https:'.$url;
        }
        if (str_starts_with($url, '/')) {
            return 'https://cdn.binhdanhocvuso.gov.vn'.$url;
        }
        if (! preg_match('#^https?://#i', $url)) {
            return 'https://cdn.binhdanhocvuso.gov.vn/'.ltrim($url, '/');
        }

        return $url;
    }

    private function storeCover(string $url, string $slug): ?string
    {
        $res = Http::timeout(90)
            ->withHeaders(['User-Agent' => 'TTHTCD-Importer/1.0', 'Referer' => 'https://www.binhdanhocvuso.gov.vn/'])
            ->get($url);
        if (! $res->successful()) {
            return null;
        }

        $bin = $res->body();
        if ($bin === '' || strlen($bin) < 100) {
            return null;
        }

        $mime = (string) ($res->header('Content-Type') ?: '');
        $ext = match (true) {
            str_contains($mime, 'png') => 'png',
            str_contains($mime, 'webp') => 'webp',
            str_contains($mime, 'gif') => 'gif',
            str_contains($mime, 'svg') => 'svg',
            default => 'jpg',
        };
        if (preg_match('/\.(png|jpe?g|webp|gif|svg)(\?|$)/i', $url, $m)) {
            $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        }

        $path = 'courses/bdhv/'.now()->format('Y/m').'/'.Str::slug(Str::limit($slug, 60, ''), '-', 'vi').'.'.$ext;
        Storage::disk('public')->put($path, $bin);

        return $path;
    }
}
