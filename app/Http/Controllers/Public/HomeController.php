<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CalendarEvent;
use App\Models\Course;
use App\Models\ExemplaryPerson;
use App\Models\LibraryItem;
use App\Models\OfficialDocument;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Support\AdminLabels;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = SiteSetting::current();
        $today = now()->toDateString();

        $news = Post::published()->where('kind', 'tin-tuc')->orderByDesc('published_date')->orderByDesc('created_at')->orderByDesc('id')->limit(10)->get();
        $featured = $news->firstWhere('featured', true) ?? $news->first();
        $sideNews = $news->when($featured, fn ($c) => $c->where('id', '!=', $featured->id))->take(6)->values();

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $weekDays = collect(range(0, 6))->map(fn ($i) => $weekStart->copy()->addDays($i)->toDateString());
        $weekEvents = CalendarEvent::query()
            ->whereBetween('event_date', [$weekDays->first(), $weekDays->last()])
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($e) => $e->event_date->toDateString());

        $subjectCounts = Course::query()
            ->where('published', true)
            ->whereNotNull('subject')
            ->where('subject', '!=', '')
            ->selectRaw('subject, count(*) as aggregate')
            ->groupBy('subject')
            ->pluck('aggregate', 'subject');

        $courseSubjects = collect();
        foreach (AdminLabels::courseSubjectSlugs() as $slug => $name) {
            $count = (int) ($subjectCounts[$name] ?? 0);
            if ($count <= 0) {
                continue;
            }
            $courseSubjects->push([
                'slug' => $slug,
                'name' => $name,
                'count' => $count,
            ]);
        }
        foreach ($subjectCounts as $name => $count) {
            if (AdminLabels::courseSubjectSlug($name) || (int) $count <= 0) {
                continue;
            }
            $courseSubjects->push([
                'slug' => Str::slug($name, '-', 'vi') ?: 'khac',
                'name' => $name,
                'count' => (int) $count,
            ]);
        }

        return view('public.home', [
            'setting' => $setting,
            'featured' => $featured,
            'sideNews' => $sideNews,
            'notices' => Post::published()->where('kind', 'thong-bao')->orderByDesc('published_date')->orderByDesc('created_at')->orderByDesc('id')->limit(8)->get(),
            'courses' => Course::query()->with('teacher')->where('published', true)->orderByDesc('created_at')->orderByDesc('id')->limit(8)->get(),
            'courseSubjects' => $courseSubjects,
            'upcoming' => CalendarEvent::query()->where('event_date', '>=', $today)->orderBy('event_date')->orderBy('start_time')->limit(4)->get(),
            'exemplaries' => ExemplaryPerson::query()->orderByDesc('id')->limit(8)->get(),
            'library' => LibraryItem::query()->orderByDesc('views')->limit(6)->get(),
            'documents' => OfficialDocument::query()->orderByDesc('issue_date')->orderByDesc('created_at')->orderByDesc('id')->limit(6)->get(),
            'weekDays' => $weekDays,
            'weekEvents' => $weekEvents,
            'today' => $today,
        ]);
    }
}
