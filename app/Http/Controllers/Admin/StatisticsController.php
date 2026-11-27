<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\ExemplaryPerson;
use App\Models\FeedbackMessage;
use App\Models\GalleryItem;
use App\Models\HeritageSite;
use App\Models\LibraryItem;
use App\Models\MonthlyStat;
use App\Models\OfficialDocument;
use App\Models\Post;
use App\Models\Registration;
use App\Models\SiteSetting;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function index(): View
    {
        $setting = SiteSetting::current();
        $mapCenter = $setting->mapCenter();
        $localityCoords = collect($setting->mapLocalities())->keyBy('name');

        $studentsByVillage = Student::query()
            ->select('village', DB::raw('count(*) as total'))
            ->whereNotNull('village')
            ->where('village', '!=', '')
            ->groupBy('village')
            ->orderByDesc('total')
            ->get();

        $villageMarkers = $studentsByVillage->map(function ($row) use ($localityCoords) {
            $coords = $localityCoords->get($row->village);
            if (! $coords) {
                return null;
            }

            return [
                'name' => $row->village,
                'total' => (int) $row->total,
                'lat' => $coords['lat'],
                'lng' => $coords['lng'],
            ];
        })->filter()->values();

        $heritageMarkers = HeritageSite::query()
            ->orderBy('name')
            ->get(['id', 'name', 'location', 'rank', 'kind'])
            ->map(function (HeritageSite $site, int $i) use ($mapCenter) {
                // Phân tán nhẹ quanh trung tâm khi chưa có tọa độ riêng
                $angle = ($i / max(1, HeritageSite::count())) * 2 * M_PI;
                $lat = $mapCenter['lat'] + 0.012 * cos($angle);
                $lng = $mapCenter['lng'] + 0.014 * sin($angle);

                return [
                    'name' => $site->name,
                    'meta' => collect([$site->rank, $site->kind, $site->location])->filter()->implode(' · '),
                    'lat' => round($lat, 5),
                    'lng' => round($lng, 5),
                ];
            });

        $monthly = MonthlyStat::query()->orderBy('month')->get();
        $topCourses = Course::query()
            ->where('published', true)
            ->orderByDesc('views')
            ->limit(6)
            ->get(['id', 'title', 'views', 'slug']);
        $topPosts = Post::query()
            ->where('status', 'da-dang')
            ->orderByDesc('views')
            ->limit(6)
            ->get(['id', 'title', 'views', 'slug', 'kind']);

        return view('admin.statistics.index', [
            'setting' => $setting,
            'kpis' => [
                ['label' => 'Khóa học', 'value' => Course::count(), 'sub' => Course::where('published', true)->count().' công khai', 'href' => route('admin.courses.index'), 'tone' => ''],
                ['label' => 'Lớp học', 'value' => ClassRoom::count(), 'sub' => 'Đang quản lý', 'href' => route('admin.classes.index'), 'tone' => ''],
                ['label' => 'Học viên', 'value' => Student::count(), 'sub' => Teacher::count().' giáo viên', 'href' => route('admin.students.index'), 'tone' => ''],
                ['label' => 'Tin đã đăng', 'value' => Post::where('status', 'da-dang')->count(), 'sub' => Post::where('status', 'cho-duyet')->count().' chờ duyệt', 'href' => route('admin.news.index'), 'tone' => 'is-warn'],
                ['label' => 'Đăng ký mới', 'value' => Registration::where('status', 'moi')->count(), 'sub' => Registration::count().' tổng cộng', 'href' => route('admin.registrations.index'), 'tone' => 'is-alert'],
                ['label' => 'Góp ý mới', 'value' => FeedbackMessage::where('status', 'moi')->count(), 'sub' => 'Hộp thư', 'href' => route('admin.feedback.index'), 'tone' => 'is-alert'],
                ['label' => 'Di tích', 'value' => HeritageSite::count(), 'sub' => ExemplaryPerson::count().' gương HT', 'href' => route('admin.heritage.index'), 'tone' => ''],
                ['label' => 'Thư viện / VB', 'value' => LibraryItem::count(), 'sub' => OfficialDocument::count().' văn bản', 'href' => route('admin.library.index'), 'tone' => ''],
            ],
            'monthly' => $monthly,
            'chartLabels' => $monthly->pluck('month')->map(fn ($m) => \Illuminate\Support\Carbon::parse($m.'-01')->format('m/Y'))->values(),
            'chartVisits' => $monthly->pluck('visits')->values(),
            'chartLearns' => $monthly->pluck('learns')->values(),
            'studentsByVillage' => $studentsByVillage,
            'mapCenter' => $mapCenter,
            'villageMarkers' => $villageMarkers,
            'heritageMarkers' => $heritageMarkers,
            'eventKinds' => CalendarEvent::query()
                ->select('kind', DB::raw('count(*) as total'))
                ->groupBy('kind')
                ->orderByDesc('total')
                ->get(),
            'galleryCount' => GalleryItem::count(),
            'topCourses' => $topCourses,
            'topPosts' => $topPosts,
            'contentViews' => [
                'courses' => (int) Course::sum('views'),
                'posts' => (int) Post::sum('views'),
                'library' => (int) LibraryItem::sum('views'),
                'documents' => (int) OfficialDocument::sum('views'),
                'heritage' => (int) HeritageSite::sum('views'),
                'exemplary' => (int) ExemplaryPerson::sum('views'),
            ],
        ]);
    }
}
