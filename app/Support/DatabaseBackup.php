<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

final class DatabaseBackup
{
    public static function directory(): string
    {
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            File::makeDirectory($dir, 0750, true);
        }

        return $dir;
    }

    /**
     * @return list<array{name: string, path: string, size: int, modified: int}>
     */
    public static function list(): array
    {
        $dir = self::directory();
        $files = collect(File::files($dir))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql') || str_ends_with($f->getFilename(), '.sql.gz'))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->values();

        return $files->map(fn ($f) => [
            'name' => $f->getFilename(),
            'path' => $f->getPathname(),
            'size' => $f->getSize(),
            'modified' => $f->getMTime(),
        ])->all();
    }

    public static function create(int $keep = 15): string
    {
        $connection = config('database.default');
        $cfg = config("database.connections.{$connection}");
        if (($cfg['driver'] ?? '') !== 'mysql') {
            throw new \RuntimeException('Backup hiện hỗ trợ MySQL.');
        }

        $stamp = now()->format('Ymd_His');
        $filename = 'tthtcd_'.$stamp.'.sql';
        $path = self::directory().'/'.$filename;

        $host = $cfg['host'] ?? '127.0.0.1';
        $port = (string) ($cfg['port'] ?? 3306);
        $db = $cfg['database'] ?? '';
        $user = $cfg['username'] ?? '';
        $pass = $cfg['password'] ?? '';

        if (! self::mysqldumpAvailable()) {
            throw new \RuntimeException('Không tìm thấy mysqldump trong container. Cài default-mysql-client.');
        }

        $cmd = [
            'mysqldump',
            '--host='.$host,
            '--port='.$port,
            '--user='.$user,
            '--single-transaction',
            '--routines',
            '--triggers',
            '--hex-blob',
            '--default-character-set=utf8mb4',
            $db,
        ];

        $result = Process::env([
            'MYSQL_PWD' => $pass,
        ])->timeout(300)->run($cmd);

        if (! $result->successful()) {
            throw new \RuntimeException('mysqldump lỗi: '.$result->errorOutput());
        }

        File::put($path, $result->output());

        // Nén nếu có gzip
        if (function_exists('gzencode')) {
            $gz = $path.'.gz';
            File::put($gz, gzencode((string) File::get($path), 6));
            File::delete($path);
            $path = $gz;
            $filename .= '.gz';
        }

        self::prune($keep);

        return $filename;
    }

    public static function pathFor(string $name): ?string
    {
        $name = basename($name);
        if (! preg_match('/^tthtcd_\d{8}_\d{6}\.sql(\.gz)?$/', $name)) {
            return null;
        }
        $path = self::directory().'/'.$name;

        return is_file($path) ? $path : null;
    }

    public static function delete(string $name): bool
    {
        $path = self::pathFor($name);
        if (! $path) {
            return false;
        }

        return File::delete($path);
    }

    public static function prune(int $keep = 15): void
    {
        $items = self::list();
        foreach (array_slice($items, max(0, $keep)) as $item) {
            File::delete($item['path']);
        }
    }

    private static function mysqldumpAvailable(): bool
    {
        $r = Process::run(['which', 'mysqldump']);

        return $r->successful() && filled(trim($r->output()));
    }

    public static function humanSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        $size = (float) $bytes;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, $i ? 1 : 0).' '.$units[$i];
    }
}
