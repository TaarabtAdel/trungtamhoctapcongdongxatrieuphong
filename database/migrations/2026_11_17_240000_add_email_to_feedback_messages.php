<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feedback_messages', function (Blueprint $table) {
            $table->string('email')->nullable()->after('phone');
            $table->timestamp('replied_at')->nullable()->after('reply');
            $table->timestamp('reply_mailed_at')->nullable()->after('replied_at');
        });
    }

    public function down(): void
    {
        Schema::table('feedback_messages', function (Blueprint $table) {
            $table->dropColumn(['email', 'replied_at', 'reply_mailed_at']);
        });
    }
};
