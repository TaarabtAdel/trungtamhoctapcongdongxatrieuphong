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
            $table->string('unit_label', 40)->nullable()->after('province');
            $table->string('locality_label', 40)->nullable()->after('unit_label');
            $table->decimal('map_center_lat', 10, 7)->nullable()->after('locality_label');
            $table->decimal('map_center_lng', 10, 7)->nullable()->after('map_center_lat');
            $table->unsignedTinyInteger('map_center_zoom')->nullable()->after('map_center_lng');
            $table->json('map_localities')->nullable()->after('map_center_zoom');
        });

        $cfg = config('tthtcd_map');
        $localities = [];
        foreach (($cfg['villages'] ?? []) as $name => $coords) {
            $localities[] = [
                'name' => $name,
                'lat' => (float) $coords['lat'],
                'lng' => (float) $coords['lng'],
            ];
        }

        DB::table('site_settings')->where('id', 1)->update([
            'unit_label' => 'Xã',
            'locality_label' => 'Thôn',
            'map_center_lat' => $cfg['center']['lat'] ?? 16.7815,
            'map_center_lng' => $cfg['center']['lng'] ?? 107.1528,
            'map_center_zoom' => $cfg['center']['zoom'] ?? 12,
            'map_localities' => json_encode($localities, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'unit_label',
                'locality_label',
                'map_center_lat',
                'map_center_lng',
                'map_center_zoom',
                'map_localities',
            ]);
        });
    }
};
