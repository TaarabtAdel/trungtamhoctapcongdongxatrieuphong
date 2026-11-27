<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('heritage_sites', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('decision');
            $table->string('managed_by', 80)->nullable()->after('cover_image');
            $table->unsignedSmallInteger('sort_order')->default(0)->after('managed_by');
        });
    }

    public function down(): void
    {
        Schema::table('heritage_sites', function (Blueprint $table) {
            $table->dropColumn(['cover_image', 'managed_by', 'sort_order']);
        });
    }
};
