<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Support\CourseProgressTracker;
use App\Support\PortalScope;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $student = $user->student;
        abort_unless($student, 403, 'Tài khoản chưa gắn hồ sơ học viên.');

        $classes = PortalScope::studentClasses($user);
        $courseIds = $classes->pluck('course_id')->filter()->unique()->values()->all();

        $progressByCourse = CourseProgress::query()
            ->where('student_id', $student->id)
            ->get()
            ->keyBy('course_id');

        foreach ($courseIds as $cid) {
            if (! $progressByCourse->has($cid)) {
                $course = Course::query()->find($cid);
                if ($course) {
                    $progressByCourse[$cid] = CourseProgressTracker::enroll($student, $course);
                }
            }
        }

        $cards = [];
        foreach ($progressByCourse as $courseId => $progress) {
            $course = Course::query()->find($courseId);
            if (! $course) {
                continue;
            }
            $pct = CourseProgressTracker::percent($progress, $course);
            $next = CourseProgressTracker::nextLessonId($progress, $course);
            $cards[] = [
                'course' => $course,
                'progress' => $progress,
                'pct' => $pct,
                'next' => $next,
                'status' => $pct >= 100 ? 'done' : ($pct > 0 ? 'continue' : 'start'),
            ];
        }

        usort($cards, fn ($a, $b) => $b['progress']->last_access <=> $a['progress']->last_access);

        return view('student.learning', [
            'portal' => 'student',
            'cards' => $cards,
        ]);
    }
}
