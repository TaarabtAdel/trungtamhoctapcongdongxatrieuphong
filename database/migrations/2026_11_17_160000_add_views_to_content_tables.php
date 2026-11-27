<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('published');
        });

        Schema::table('exemplary_people', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('avatar');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('file_size');
        });

        Schema::table('heritage_sites', function (Blueprint $table) {
            $table->unsignedBigInteger('views')->default(0)->after('visit_tips');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('views');
        });
        Schema::table('exemplary_people', function (Blueprint $table) {
            $table->dropColumn('views');
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('views');
        });
        Schema::table('heritage_sites', function (Blueprint $table) {
            $table->dropColumn('views');
        });
    }
};
