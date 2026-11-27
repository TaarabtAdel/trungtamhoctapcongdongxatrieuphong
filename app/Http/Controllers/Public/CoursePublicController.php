<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\AdminLabels;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CoursePublicController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $nhom = trim((string) $request->query('nhom', ''));
        $subjectSlug = trim((string) $request->query('linh-vuc', ''));
        $levelSlug = trim((string) $request->query('trinh-do', ''));

        $subject = $subjectSlug !== '' ? AdminLabels::resolveCourseSubject($subjectSlug) : null;
        $level = $levelSlug !== '' ? AdminLabels::resolveCourseLevel($levelSlug) : null;
        $subjectSlug = $subject ? AdminLabels::courseSubjectSlug($subject) : null;
        $levelSlug = $level ? AdminLabels::courseLevelSlug($level) : null;

        $base = Course::query()
            ->where('published', true)
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('title', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%")
                    ->orWhere('subject', 'like', "%{$q}%");
            }))
            ->when($nhom !== '', function ($query) use ($nhom) {
                $query->whereHas('programGroup', fn ($g) => $g->where('slug', $nhom));
            });

        $courses = (clone $base)
            ->with('teacher')
            ->when($subject, fn ($query) => $query->where('subject', $subject))
            ->when($level, fn ($query) => $query->where('level', $level))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $subjectCounts = (clone $base)
            ->when($level, fn ($query) => $query->where('level', $level))
            ->whereNotNull('subject')
            ->where('subject', '!=', '')
            ->selectRaw('subject, count(*) as aggregate')
            ->groupBy('subject')
            ->pluck('aggregate', 'subject');

        $levelCounts = (clone $base)
            ->when($subject, fn ($query) => $query->where('subject', $subject))
            ->whereNotNull('level')
            ->where('level', '!=', '')
            ->selectRaw('level, count(*) as aggregate')
            ->groupBy('level')
            ->pluck('aggregate', 'level');

        $subjects = collect();
        foreach (AdminLabels::courseSubjectSlugs() as $slug => $name) {
            $count = (int) ($subjectCounts[$name] ?? 0);
            if ($count <= 0) {
                continue;
            }
            $subjects->push([
                'slug' => $slug,
                'name' => $name,
                'count' => $count,
            ]);
        }
        foreach ($subjectCounts as $name => $count) {
            if (AdminLabels::courseSubjectSlug($name) || (int) $count <= 0) {
                continue;
            }
            $subjects->push([
                'slug' => Str::slug($name, '-', 'vi') ?: 'khac',
                'name' => $name,
                'count' => (int) $count,
            ]);
        }

        $levels = collect();
        foreach (AdminLabels::courseLevelSlugs() as $slug => $name) {
            $count = (int) ($levelCounts[$name] ?? 0);
            if ($count <= 0) {
                continue;
            }
            $levels->push([
                'slug' => $slug,
                'name' => $name,
                'count' => $count,
            ]);
        }

        return view('public.courses.index', [
            'courses' => $courses,
            'q' => $q,
            'nhom' => $nhom,
            'subject' => $subject,
            'level' => $level,
            'subjectSlug' => $subjectSlug,
            'levelSlug' => $levelSlug,
            'subjects' => $subjects,
            'levels' => $levels,
            'totalAll' => (clone $base)->count(),
        ]);
    }

    public function show(Course $course): View
    {
        abort_unless($course->published, 404);
        $course->increment('views');
        $course->refresh()->load(['teacher', 'programGroup']);

        return view('public.courses.show', compact('course'));
    }
}
