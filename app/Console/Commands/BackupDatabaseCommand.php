<?php

namespace App\Console\Commands;

use App\Support\DatabaseBackup;
use Illuminate\Console\Command;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'tthtcd:backup-db {--keep=15 : Số bản backup giữ lại}';

    protected $description = 'Sao lưu CSDL MySQL vào storage/app/backups';

    public function handle(): int
    {
        try {
            $name = DatabaseBackup::create((int) $this->option('keep'));
            $this->info('Backup OK: '.$name);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
