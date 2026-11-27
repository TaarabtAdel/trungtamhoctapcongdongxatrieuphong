<?php

namespace App\Console\Commands;

use App\Models\HeritageSite;
use Illuminate\Console\Command;

class ImportHeritageTrieuPhongCommand extends Command
{
    protected $signature = 'tthtcd:import-heritage-trieu-phong
                            {--replace : Xóa các di tích mã cũ (tp-1… / không thuộc danh mục 80)}';

    protected $description = 'Nhập 80 di tích từ danh mục Cổng TTĐT Triệu Phong (JSON seed)';

    public function handle(): int
    {
        $path = database_path('seeders/data/heritage_trieu_phong.json');
        if (! is_file($path)) {
            $this->error('Thiếu file '.$path);

            return self::FAILURE;
        }

        $rows = json_decode((string) file_get_contents($path), true);
        if (! is_array($rows) || $rows === []) {
            $this->error('JSON rỗng hoặc không hợp lệ.');

            return self::FAILURE;
        }

        $codes = [];
        $ok = 0;
        foreach ($rows as $row) {
            $code = (string) ($row['code'] ?? '');
            if ($code === '') {
                continue;
            }
            $codes[] = $code;
            HeritageSite::query()->updateOrCreate(['code' => $code], [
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
                'article' => array_map(
                    fn ($para) => '<p>'.e((string) $para).'</p>',
                    $row['article'] ?? []
                ),
                'visit_tips' => $row['visit_tips'] ?? [],
            ]);
            $ok++;
            $this->line('✓ '.$row['name']);
        }

        if ($this->option('replace')) {
            $removed = HeritageSite::query()
                ->whereNotIn('code', $codes)
                ->delete();
            $this->warn("Đã đưa vào thùng rác {$removed} di tích ngoài danh mục.");
        }

        $this->info("Xong: {$ok} di tích.");

        return self::SUCCESS;
    }
}
