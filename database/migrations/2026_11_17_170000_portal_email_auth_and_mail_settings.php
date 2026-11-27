<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            if (! Schema::hasColumn('teachers', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
        });
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
        });

        // Bỏ unique username trước khi drop (MySQL)
        $this->dropUniqueIfExists('teachers', 'teachers_username_unique');
        $this->dropUniqueIfExists('students', 'students_username_unique');

        Schema::table('teachers', function (Blueprint $table) {
            if (Schema::hasColumn('teachers', 'username')) {
                $table->dropColumn('username');
            }
        });
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'username')) {
                $table->dropColumn('username');
            }
        });

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'mail_mailer')) {
                $table->string('mail_mailer', 30)->nullable()->after('seo_description');
                $table->string('mail_host', 120)->nullable()->after('mail_mailer');
                $table->unsignedInteger('mail_port')->nullable()->after('mail_host');
                $table->string('mail_username', 120)->nullable()->after('mail_port');
                $table->text('mail_password')->nullable()->after('mail_username');
                $table->string('mail_encryption', 20)->nullable()->after('mail_password');
                $table->string('mail_from_address', 120)->nullable()->after('mail_encryption');
                $table->string('mail_from_name', 120)->nullable()->after('mail_from_address');
                $table->boolean('mail_notify_account')->default(true)->after('mail_from_name');
                $table->boolean('mail_notify_enrollment')->default(true)->after('mail_notify_account');
            }
        });

        // Index phone trên users để tìm đăng nhập
        Schema::table('users', function (Blueprint $table) {
            if (! $this->indexExists('users', 'users_phone_index')) {
                $table->index('phone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            foreach ([
                'mail_mailer', 'mail_host', 'mail_port', 'mail_username', 'mail_password',
                'mail_encryption', 'mail_from_address', 'mail_from_name',
                'mail_notify_account', 'mail_notify_enrollment',
            ] as $col) {
                if (Schema::hasColumn('site_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('teachers', function (Blueprint $table) {
            if (! Schema::hasColumn('teachers', 'username')) {
                $table->string('username')->nullable();
            }
            if (Schema::hasColumn('teachers', 'email')) {
                $table->dropColumn('email');
            }
        });
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'username')) {
                $table->string('username')->nullable();
            }
            if (Schema::hasColumn('students', 'email')) {
                $table->dropColumn('email');
            }
        });
    }

    private function dropUniqueIfExists(string $table, string $index): void
    {
        try {
            Schema::table($table, function (Blueprint $blueprint) use ($index) {
                $blueprint->dropUnique($index);
            });
        } catch (\Throwable) {
            // index có thể không tồn tại trên mọi môi trường
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        $db = DB::getDatabaseName();
        $row = DB::selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?',
            [$db, $table, $index]
        );

        return ((int) ($row->c ?? 0)) > 0;
    }
};
