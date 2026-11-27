<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventPublicController extends Controller
{
    public const KIND_LABELS = [
        'lop-hoc' => 'Lớp học',
        'hoat-dong' => 'Hoạt động',
        'hoi-nghi' => 'Hội nghị',
        'tap-huan' => 'Tập huấn',
        'su-kien' => 'Sự kiện',
    ];

    public function index(Request $request): View
    {
        $view = in_array($request->get('xem'), ['tuan', 'thang', 'quy', 'sap-toi'], true)
            ? $request->get('xem')
            : 'tuan';
        $kind = (string) $request->get('loai', '');
        if ($kind !== '' && ! array_key_exists($kind, self::KIND_LABELS)) {
            $kind = '';
        }

        $today = now()->startOfDay();
        try {
            $anchor = $request->filled('ngay')
                ? Carbon::parse($request->get('ngay'))->startOfDay()
                : $today->copy();
        } catch (\Throwable) {
            $anchor = $today->copy();
        }

        $fromInput = $request->get('tu');
        $toInput = $request->get('den');
        $customRange = false;

        try {
            $customFrom = $fromInput ? Carbon::parse($fromInput)->startOfDay() : null;
            $customTo = $toInput ? Carbon::parse($toInput)->startOfDay() : null;
        } catch (\Throwable) {
            $customFrom = null;
            $customTo = null;
        }

        if ($customFrom || $customTo) {
            $customRange = true;
            $rangeStart = ($customFrom ?? $customTo)->copy();
            $rangeEnd = ($customTo ?? $customFrom)->copy();
            if ($rangeEnd->lt($rangeStart)) {
                [$rangeStart, $rangeEnd] = [$rangeEnd, $rangeStart];
            }
            $periodTitle = 'Từ '.$rangeStart->format('d/m/Y').' đến '.$rangeEnd->format('d/m/Y');
            $prevAnchor = $rangeStart->copy()->subDays(max(1, $rangeStart->diffInDays($rangeEnd) + 1));
            $nextAnchor = $rangeEnd->copy()->addDay();
        } else {
            [$rangeStart, $rangeEnd, $periodTitle, $prevAnchor, $nextAnchor] = $this->periodBounds($view, $anchor);
        }

        $query = CalendarEvent::query()
            ->whereDate('event_date', '>=', $rangeStart->toDateString())
            ->whereDate('event_date', '<=', $rangeEnd->toDateString())
            ->when($kind !== '', fn ($q) => $q->where('kind', $kind))
            ->orderBy('event_date')
            ->orderBy('start_time');

        $perPage = $view === 'tuan' && ! $customRange ? 50 : 10;
        $events = $query->paginate($perPage)->withQueryString();

        $weekDays = [];
        if ($view === 'tuan' && ! $customRange) {
            for ($i = 0; $i < 7; $i++) {
                $weekDays[] = $rangeStart->copy()->addDays($i)->toDateString();
            }
        }

        $eventsByDate = $events->getCollection()->groupBy(
            fn (CalendarEvent $e) => optional($e->event_date)->toDateString()
        );

        return view('public.events.index', [
            'events' => $events,
            'eventsByDate' => $eventsByDate,
            'weekDays' => $weekDays,
            'view' => $view,
            'kind' => $kind,
            'kindLabels' => self::KIND_LABELS,
            'anchor' => $anchor,
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'periodTitle' => $periodTitle,
            'prevAnchor' => $prevAnchor,
            'nextAnchor' => $nextAnchor,
            'today' => $today->toDateString(),
            'customRange' => $customRange,
            'fromInput' => $customFrom?->toDateString() ?? ($fromInput ?: ''),
            'toInput' => $customTo?->toDateString() ?? ($toInput ?: ''),
            'weekdayLong' => ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'],
        ]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string, 3: Carbon, 4: Carbon}
     */
    private function periodBounds(string $view, Carbon $anchor): array
    {
        if ($view === 'thang') {
            $start = $anchor->copy()->startOfMonth();
            $end = $anchor->copy()->endOfMonth()->startOfDay();
            $title = 'Tháng '.$anchor->format('n/Y');

            return [$start, $end, $title, $start->copy()->subMonth(), $start->copy()->addMonth()];
        }

        if ($view === 'quy') {
            $quarter = (int) ceil($anchor->month / 3);
            $startMonth = ($quarter - 1) * 3 + 1;
            $start = $anchor->copy()->month($startMonth)->startOfMonth();
            $end = $start->copy()->addMonths(2)->endOfMonth()->startOfDay();
            $roman = ['I', 'II', 'III', 'IV'][$quarter - 1];
            $title = 'Quý '.$roman.'/'.$anchor->year;

            return [$start, $end, $title, $start->copy()->subMonths(3), $start->copy()->addMonths(3)];
        }

        if ($view === 'sap-toi') {
            $start = now()->startOfDay();
            $end = now()->addMonths(6)->endOfDay()->startOfDay();
            $title = 'Sắp tới (6 tháng)';

            return [$start, $end, $title, $start->copy()->subMonths(6), $start->copy()->addMonths(6)];
        }

        // tuần — Monday start
        $start = $anchor->copy()->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->addDays(6);
        $title = 'Tuần '.$start->format('d/m').' – '.$end->format('d/m/Y');

        return [$start, $end, $title, $start->copy()->subWeek(), $start->copy()->addWeek()];
    }
}
