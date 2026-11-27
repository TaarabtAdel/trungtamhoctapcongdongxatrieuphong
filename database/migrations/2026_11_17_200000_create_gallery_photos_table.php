<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_item_id')->constrained('gallery_items')->cascadeOnDelete();
            $table->string('media_path');
            $table->string('caption', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->string('summary', 500)->nullable()->after('title');
        });

        // Chuyển media_path ảnh cũ thành photo đầu tiên
        $items = DB::table('gallery_items')
            ->whereNotNull('media_path')
            ->where('media_path', '!=', '')
            ->where('type', '!=', 'video')
            ->get(['id', 'media_path', 'title']);

        foreach ($items as $item) {
            $exists = DB::table('gallery_photos')->where('gallery_item_id', $item->id)->exists();
            if ($exists) {
                continue;
            }
            DB::table('gallery_photos')->insert([
                'gallery_item_id' => $item->id,
                'media_path' => $item->media_path,
                'caption' => $item->title,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_photos');
        Schema::table('gallery_items', function (Blueprint $table) {
            $table->dropColumn('summary');
        });
    }
};
