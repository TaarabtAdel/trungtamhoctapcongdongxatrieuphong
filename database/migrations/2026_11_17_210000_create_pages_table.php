<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable()->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('path')->nullable();
            $table->string('body_type', 20)->default('html');
            $table->longText('content')->nullable();
            $table->json('links')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        $setting = DB::table('site_settings')->orderBy('id')->first();
        $now = now();

        $rows = [
            [
                'key' => 'about',
                'slug' => 'gioi-thieu',
                'title' => 'Giới thiệu',
                'path' => '/gioi-thieu',
                'body_type' => 'html',
                'content' => $setting->about_html ?? null,
                'links' => null,
                'sort_order' => 1,
            ],
            [
                'key' => 'plan_intro',
                'slug' => 'ke-hoach-gioi-thieu',
                'title' => 'Kế hoạch học tập — phần giới thiệu',
                'path' => '/ke-hoach',
                'body_type' => 'html',
                'content' => $setting->plan_html ?? null,
                'links' => null,
                'sort_order' => 2,
            ],
            [
                'key' => 'lifelong',
                'slug' => 'hoc-tap-suot-doi',
                'title' => 'Học tập suốt đời',
                'path' => '/hoc-tap-suot-doi',
                'body_type' => 'html',
                'content' => $setting->lifelong_html ?? null,
                'links' => null,
                'sort_order' => 3,
            ],
            [
                'key' => 'links',
                'slug' => 'lien-ket',
                'title' => 'Liên kết nhanh',
                'path' => '/lien-ket',
                'body_type' => 'links',
                'content' => null,
                'links' => $setting->quick_links ?? null,
                'sort_order' => 4,
            ],
        ];

        foreach ($rows as $row) {
            DB::table('pages')->insert([
                'key' => $row['key'],
                'slug' => $row['slug'],
                'title' => $row['title'],
                'path' => $row['path'],
                'body_type' => $row['body_type'],
                'content' => $row['content'],
                'links' => is_string($row['links']) ? $row['links'] : ($row['links'] ? json_encode($row['links'], JSON_UNESCAPED_UNICODE) : null),
                'is_system' => true,
                'published' => true,
                'sort_order' => $row['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
