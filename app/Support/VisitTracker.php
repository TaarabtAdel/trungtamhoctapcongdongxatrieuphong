<?php

namespace App\Support;

use App\Models\SiteSetting;
use App\Models\VisitDay;
use Illuminate\Support\Facades\DB;

final class VisitTracker
{
    public static function hit(): void
    {
        $today = now()->toDateString();

        $row = VisitDay::query()->firstOrCreate(
            ['visit_date' => $today],
            ['visits' => 0]
        );
        VisitDay::query()->whereKey($row->id)->update([
            'visits' => DB::raw('visits + 1'),
            'updated_at' => now(),
        ]);
    }

    public static function today(): int
    {
        return (int) VisitDay::query()
            ->whereDate('visit_date', now()->toDateString())
            ->value('visits');
    }

    public static function total(): int
    {
        $base = (int) (SiteSetting::current()->visit_base ?? 0);
        $sum = (int) VisitDay::query()->sum('visits');

        return $base + $sum;
    }

    public static function format(int $n): string
    {
        return number_format($n, 0, ',', '.');
    }
}
