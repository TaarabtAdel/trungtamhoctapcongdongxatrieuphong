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
        Schema::create('course_taxonomies', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20); // linh-vuc | trinh-do
            $table->string('name');
            $table->string('slug');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['kind', 'slug']);
            $table->index(['kind', 'published', 'sort_order']);
        });

        $subjects = [
            'giao-duc-nang-luc-so' => 'Giáo dục – Phát triển năng lực số',
            'cntt-ai' => 'CNTT - AI',
            'chinh-phu-so' => 'Chính phủ số - Chuyển đổi số',
            'giao-thong' => 'Giao thông',
            'phap-luat' => 'Pháp luật – Quản lý nhà nước',
            'nghe-thuat' => 'Nghệ thuật – Sáng tạo',
            'dang-quan-tam' => 'Đang quan tâm',
            'kinh-doanh' => 'Kinh doanh – Dịch vụ – Đời sống',
            'suc-khoe' => 'Sức khỏe – Thể chất',
        ];
        $levels = [
            'co-ban' => 'Cơ bản',
            'nhan-thuc' => 'Nhận thức',
            'chuyen-sau' => 'Chuyên sâu',
            'nang-cao' => 'Nâng cao',
        ];

        $now = now();
        $order = 0;
        foreach ($subjects as $slug => $name) {
            DB::table('course_taxonomies')->insert([
                'kind' => 'linh-vuc',
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $order++,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        $order = 0;
        foreach ($levels as $slug => $name) {
            DB::table('course_taxonomies')->insert([
                'kind' => 'trinh-do',
                'name' => $name,
                'slug' => $slug,
                'sort_order' => $order++,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Bổ sung giá trị đang dùng trên khóa học nhưng chưa có trong danh mục mặc định
        if (Schema::hasTable('courses')) {
            foreach (['subject' => 'linh-vuc', 'level' => 'trinh-do'] as $column => $kind) {
                $names = DB::table('courses')
                    ->whereNotNull($column)
                    ->where($column, '!=', '')
                    ->distinct()
                    ->pluck($column);
                foreach ($names as $name) {
                    $name = trim((string) $name);
                    if ($name === '') {
                        continue;
                    }
                    $exists = DB::table('course_taxonomies')
                        ->where('kind', $kind)
                        ->where(function ($q) use ($name) {
                            $q->where('name', $name)->orWhere('slug', Str::slug($name, '-', 'vi'));
                        })
                        ->exists();
                    if ($exists) {
                        continue;
                    }
                    $base = Str::slug($name, '-', 'vi') ?: 'muc';
                    $slug = $base;
                    $i = 2;
                    while (DB::table('course_taxonomies')->where('kind', $kind)->where('slug', $slug)->exists()) {
                        $slug = $base.'-'.$i++;
                    }
                    $max = (int) DB::table('course_taxonomies')->where('kind', $kind)->max('sort_order');
                    DB::table('course_taxonomies')->insert([
                        'kind' => $kind,
                        'name' => $name,
                        'slug' => $slug,
                        'sort_order' => $max + 1,
                        'published' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_taxonomies');
    }
};
