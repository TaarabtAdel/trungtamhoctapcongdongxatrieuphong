<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('commune')->nullable()->after('id');
            $table->string('center_name')->nullable()->after('commune');
            $table->string('short_name')->nullable()->after('center_name');
            $table->string('agency')->nullable()->after('short_name');
            $table->string('province')->nullable()->after('agency');
        });

        DB::table('site_settings')->where('id', 1)->update([
            'commune' => 'Triệu Phong',
            'center_name' => 'Trung tâm Học tập cộng đồng xã Triệu Phong',
            'short_name' => 'TTHTCĐ Triệu Phong',
            'agency' => 'UBND xã Triệu Phong',
            'province' => 'Quảng Trị',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['commune', 'center_name', 'short_name', 'agency', 'province']);
        });
    }
};
