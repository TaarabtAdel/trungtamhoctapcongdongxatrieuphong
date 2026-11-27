<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'recaptcha_enabled')) {
                $table->boolean('recaptcha_enabled')->default(false)->after('mail_notify_enrollment');
                $table->string('recaptcha_site_key', 120)->nullable()->after('recaptcha_enabled');
                $table->text('recaptcha_secret_key')->nullable()->after('recaptcha_site_key');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach (['recaptcha_enabled', 'recaptcha_site_key', 'recaptcha_secret_key'] as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
