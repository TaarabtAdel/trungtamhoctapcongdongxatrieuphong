<?php

namespace App\Console\Commands;

use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportSachwebQuangTriCommand extends Command
{
    protected $signature = 'tthtcd:import-sachweb
        {--category= : Chỉ import 1 danh mục theo external_id (idbook danh mục)}
        {--pages=3 : Số trang tối đa mỗi danh mục (0 = tới hết / tối đa 50)}
        {--dry-run : Chỉ quét, không ghi DB}';

    protected $description = 'Import ebook từ https://sachweb.com/ebookthuvien/thuvientinhquangtri/';

    private const BASE = 'https://sachweb.com/ebookthuvien/thuvientinhquangtri';

    public function handle(): int
    {
        $maxPages = (int) $this->option('pages');
        if ($maxPages <= 0) {
            $maxPages = 50;
        }
        $dry = (bool) $this->option('dry-run');
        $only = trim((string) $this->option('category'));

        $cats = LibraryCategory::query()
            ->when($only !== '', fn ($q) => $q->where('external_id', $only))
            ->whereNotNull('external_id')
            ->ordered()
            ->get();

        if ($cats->isEmpty()) {
            $this->error('Không có danh mục thư viện (external_id). Chạy migrate trước.');

            return self::FAILURE;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($cats as $cat) {
            $this->info("Danh mục: {$cat->name} (idbook={$cat->external_id})");
            $seenIds = [];
            for ($page = 1; $page <= $maxPages; $page++) {
                $url = self::BASE.'/product.aspx?idbook='.$cat->external_id.($page > 1 ? '&page='.$page : '');
                $html = $this->fetch($url);
                if ($html === null) {
                    $this->warn("  Không tải được trang {$page}");
                    break;
                }
                $books = $this->parseBooks($html);
                if ($books === []) {
                    if ($page === 1) {
                        $this->warn('  Không thấy sách trên trang 1');
                    }
                    break;
                }
                $newOnPage = 0;
                foreach ($books as $book) {
                    if (isset($seenIds[$book['external_id']])) {
                        continue;
                    }
                    $seenIds[$book['external_id']] = true;
                    $newOnPage++;

                    if ($dry) {
                        $this->line('  + '.$book['title']);
                        $imported++;
                        continue;
                    }

                    $existing = LibraryItem::withTrashed()->where('external_id', $book['external_id'])->first();
                    if ($existing) {
                        $existing->fill([
                            'title' => $book['title'],
                            'author' => $book['author'],
                            'cover_image' => $book['cover'],
                            'external_url' => $book['url'],
                            'library_category_id' => $cat->id,
                            'group_slug' => $cat->slug,
                            'type' => 'ebook',
                            'format' => 'Ebook · Xem online',
                            'views' => max((int) $existing->views, $book['views']),
                        ]);
                        if ($existing->trashed()) {
                            $existing->restore();
                        }
                        $existing->save();
                        $skipped++;
                        continue;
                    }

                    LibraryItem::query()->create([
                        'title' => $book['title'],
                        'type' => 'ebook',
                        'library_category_id' => $cat->id,
                        'group_slug' => $cat->slug,
                        'format' => 'Ebook · Xem online',
                        'author' => $book['author'],
                        'views' => $book['views'],
                        'description' => '<p>Ebook từ Thư viện tỉnh Quảng Trị (sachweb).</p>',
                        'external_url' => $book['url'],
                        'cover_image' => $book['cover'],
                        'external_id' => $book['external_id'],
                    ]);
                    $imported++;
                }
                $this->line("  Trang {$page}: ".count($books)." mục (mới quét {$newOnPage})");
                if ($newOnPage === 0) {
                    break;
                }
                usleep(250000);
            }
        }

        $this->info(($dry ? '[dry-run] ' : '')."Xong. Thêm mới/quét: {$imported}, cập nhật sẵn có: {$skipped}");

        return self::SUCCESS;
    }

    private function fetch(string $url): ?string
    {
        try {
            $res = Http::timeout(45)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; TTHTCDBot/1.0)'])
                ->get($url);
            if (! $res->successful()) {
                return null;
            }

            return $res->body();
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return list<array{external_id:string,title:string,author:?string,views:int,cover:?string,url:string}> */
    private function parseBooks(string $html): array
    {
        $out = [];
        if (! preg_match_all('/<figure[^>]*>(.*?)<\/figure>/is', $html, $figures)) {
            return [];
        }

        foreach ($figures[1] as $block) {
            if (! preg_match('/Demluotdoc\.aspx\?idbook=(\d+)/i', $block, $idm)) {
                continue;
            }
            $id = $idm[1];
            $title = '';
            if (preg_match('/<strong[^>]*>(.*?)<\/strong>/is', $block, $tm)) {
                $title = trim(html_entity_decode(strip_tags($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            if ($title === '' && preg_match('/<h3[^>]*>\s*<a[^>]*>(.*?)<\/a>/is', $block, $tm)) {
                $title = trim(html_entity_decode(strip_tags($tm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            if ($title === '' || strcasecmp($title, 'sachweb') === 0 || strcasecmp($title, 'Xem online') === 0) {
                continue;
            }

            $author = null;
            if (preg_match('/Tác giả:\s*([^<]+)/u', $block, $am)) {
                $author = trim(html_entity_decode($am[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            $views = 0;
            if (preg_match('/Lượt đọc:\s*(\d+)/u', $block, $vm)) {
                $views = (int) $vm[1];
            }
            $cover = null;
            if (preg_match('/src=["\']([^"\']*\/Upload\/sach\/[^"\']+)["\']/i', $block, $cm)) {
                $cover = preg_replace('#(?<!:)/{2,}#', '/', $cm[1]);
                if (str_starts_with($cover, '//')) {
                    $cover = 'https:'.$cover;
                }
            }

            $out[] = [
                'external_id' => $id,
                'title' => Str::limit($title, 250, ''),
                'author' => $author ? Str::limit($author, 120, '') : null,
                'views' => $views,
                'cover' => $cover,
                // Demluotdoc bị chặn Referer/direct link → trỏ về trang thư viện
                'url' => self::BASE.'/',
            ];
        }

        return $out;
    }
}
