<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('hero_image')->nullable()->after('hero_subtitle');
            $table->string('hero_eyebrow')->nullable()->after('hero_image');
            $table->string('hero_cta1_label')->nullable()->after('hero_eyebrow');
            $table->string('hero_cta1_url')->nullable()->after('hero_cta1_label');
            $table->string('hero_cta2_label')->nullable()->after('hero_cta1_url');
            $table->string('hero_cta2_url')->nullable()->after('hero_cta2_label');
            $table->boolean('hero_show_search')->default(true)->after('hero_cta2_url');
            $table->boolean('hero_show_upcoming')->default(true)->after('hero_show_search');

            $table->string('footer_brand_kicker')->nullable()->after('slogan');
            $table->text('footer_note')->nullable()->after('footer_brand_kicker');
            $table->string('footer_copyright')->nullable()->after('footer_note');
            $table->string('footer_credit')->nullable()->after('footer_copyright');
            $table->boolean('footer_show_sections')->default(true)->after('footer_credit');
            $table->boolean('footer_show_learn')->default(true)->after('footer_show_sections');
            $table->json('footer_learn_links')->nullable()->after('footer_show_learn');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_image',
                'hero_eyebrow',
                'hero_cta1_label',
                'hero_cta1_url',
                'hero_cta2_label',
                'hero_cta2_url',
                'hero_show_search',
                'hero_show_upcoming',
                'footer_brand_kicker',
                'footer_note',
                'footer_copyright',
                'footer_credit',
                'footer_show_sections',
                'footer_show_learn',
                'footer_learn_links',
            ]);
        });
    }
};
