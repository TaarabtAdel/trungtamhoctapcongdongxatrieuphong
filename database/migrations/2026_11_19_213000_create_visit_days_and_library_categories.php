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
        Schema::create('visit_days', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date')->unique();
            $table->unsignedBigInteger('visits')->default(0);
            $table->timestamps();
        });

        if (Schema::hasTable('site_settings') && ! Schema::hasColumn('site_settings', 'visit_base')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->unsignedBigInteger('visit_base')->default(0)->after('footer_show_learn');
            });
        }

        Schema::create('library_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('external_id', 40)->nullable()->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('library_items', function (Blueprint $table) {
            $table->foreignId('library_category_id')->nullable()->after('type')
                ->constrained('library_categories')->nullOnDelete();
            $table->string('cover_image')->nullable()->after('file_size');
            $table->string('external_id', 40)->nullable()->after('cover_image')->index();
        });

        $categories = [
            ['2', 'Văn học'],
            ['3', 'Tốt đời đẹp đạo'],
            ['4', 'Giáo trình'],
            ['8', 'Sức khỏe & Cuộc sống'],
            ['9', 'Lịch sử - Chính trị'],
            ['10', 'Văn hóa xã hội'],
            ['21', 'Kinh tế'],
            ['51', 'Ebook khác'],
            ['55', 'Thiếu nhi'],
            ['58', 'Ebook các Nhà xuất bản'],
            ['88', 'KGVH Hồ Chí Minh'],
            ['94', 'Ngoại ngữ - Từ điển'],
        ];
        $now = now();
        foreach ($categories as $i => [$extId, $name]) {
            DB::table('library_categories')->insert([
                'name' => $name,
                'slug' => Str::slug($name, '-', 'vi') ?: ('danh-muc-'.$extId),
                'external_id' => $extId,
                'sort_order' => $i,
                'published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('library_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('library_category_id');
            $table->dropColumn(['cover_image', 'external_id']);
        });
        Schema::dropIfExists('library_categories');
        if (Schema::hasColumn('site_settings', 'visit_base')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $table->dropColumn('visit_base');
            });
        }
        Schema::dropIfExists('visit_days');
    }
};
