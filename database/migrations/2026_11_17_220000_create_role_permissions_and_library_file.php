<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role', 40);
            $table->string('permission_key', 120);
            $table->timestamps();
            $table->unique(['role', 'permission_key']);
        });

        Schema::table('library_items', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('external_url');
            $table->string('file_size')->nullable()->after('file_path');
        });

        // Xóa credit footer cũ
        if (Schema::hasColumn('site_settings', 'footer_credit')) {
            DB::table('site_settings')->update(['footer_credit' => null]);
        }

        // Quyền mặc định cho reviewer: mọi mục menu trừ người dùng / cấu hình / backup
        $menu = require config_path('admin_menu.php');
        $now = now();
        $rows = [];
        foreach ($menu as $group) {
            foreach ($group['children'] ?? [] as $item) {
                $key = $item['route'] ?? null;
                if (! $key) {
                    continue;
                }
                $locked = $item['roles'] ?? null;
                if (is_array($locked) && ! in_array('reviewer', $locked, true)) {
                    continue;
                }
                if (in_array($key, ['admin.users.index', 'admin.settings.edit', 'admin.backups.index'], true)) {
                    continue;
                }
                $rows[] = [
                    'role' => 'reviewer',
                    'permission_key' => $key,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if ($rows !== []) {
            DB::table('role_permissions')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::table('library_items', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_size']);
        });
    }
};
