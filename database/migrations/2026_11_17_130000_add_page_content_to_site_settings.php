<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->longText('about_html')->nullable()->after('seo_description');
            $table->longText('plan_html')->nullable()->after('about_html');
            $table->longText('lifelong_html')->nullable()->after('plan_html');
            $table->json('quick_links')->nullable()->after('lifelong_html');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['about_html', 'plan_html', 'lifelong_html', 'quick_links']);
        });
    }
};
