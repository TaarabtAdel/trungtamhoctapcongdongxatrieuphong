<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->default('tin-tuc'); // tin-tuc | thong-bao
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'sort_order']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('post_category_id')
                ->nullable()
                ->after('category')
                ->constrained('post_categories')
                ->nullOnDelete();
        });

        $this->seedFromExistingPosts();
        $this->migrateRolePermissions();
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('post_category_id');
        });
        Schema::dropIfExists('post_categories');
    }

    private function seedFromExistingPosts(): void
    {
        if (! Schema::hasTable('posts')) {
            return;
        }

        $rows = DB::table('posts')
            ->select('kind', 'category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->get();

        $map = []; // kind|name => id
        $sort = ['tin-tuc' => 0, 'thong-bao' => 0];

        foreach ($rows as $row) {
            $kind = in_array($row->kind, ['tin-tuc', 'thong-bao'], true) ? $row->kind : 'tin-tuc';
            $name = trim((string) $row->category);
            if ($name === '') {
                continue;
            }
            $key = $kind.'|'.mb_strtolower($name);
            if (isset($map[$key])) {
                continue;
            }

            $base = Str::slug(Str::limit($name, 80, ''), '-', 'vi') ?: 'danh-muc';
            $slug = $base;
            $i = 2;
            while (DB::table('post_categories')->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$i;
                $i++;
            }

            $id = DB::table('post_categories')->insertGetId([
                'kind' => $kind,
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $sort[$kind] ?? 0,
                'published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $map[$key] = $id;
            $sort[$kind] = ($sort[$kind] ?? 0) + 10;
        }

        foreach ($map as $key => $id) {
            [$kind, $nameLower] = explode('|', $key, 2);
            DB::table('posts')
                ->where('kind', $kind)
                ->whereRaw('LOWER(TRIM(category)) = ?', [$nameLower])
                ->update(['post_category_id' => $id]);
        }
    }

    private function migrateRolePermissions(): void
    {
        if (! Schema::hasTable('role_permissions')) {
            return;
        }

        $rows = DB::table('role_permissions')
            ->where('permission_key', 'admin.posts.index')
            ->get();

        foreach ($rows as $row) {
            foreach (['admin.news.index', 'admin.notices.index', 'admin.post-categories.index'] as $key) {
                $exists = DB::table('role_permissions')
                    ->where('role', $row->role)
                    ->where('permission_key', $key)
                    ->exists();
                if (! $exists) {
                    DB::table('role_permissions')->insert([
                        'role' => $row->role,
                        'permission_key' => $key,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            DB::table('role_permissions')->where('id', $row->id)->delete();
        }
    }
};
