<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('source', 20)->default('noi-bo')->after('mode');
            $table->string('external_url', 1000)->nullable()->after('source');
        });

        // Khóa import từ Bình dân học vụ số → nguồn ngoài
        DB::table('courses')
            ->where(function ($q) {
                $q->where('slug', 'like', 'bdhv-%')
                    ->orWhere('cover', 'like', 'courses/bdhv/%')
                    ->orWhere('summary', 'like', '%binhdanhocvuso.gov.vn%');
            })
            ->update(['source' => 'ngoai']);

        $rows = DB::table('courses')
            ->where('source', 'ngoai')
            ->where(function ($q) {
                $q->whereNull('external_url')->orWhere('external_url', '');
            })
            ->whereNotNull('summary')
            ->get(['id', 'summary']);

        foreach ($rows as $row) {
            if (preg_match('/href=["\'](https?:\/\/[^"\']*binhdanhocvuso\.gov\.vn[^"\']*)["\']/i', (string) $row->summary, $m)) {
                DB::table('courses')->where('id', $row->id)->update([
                    'external_url' => html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['source', 'external_url']);
        });
    }
};
