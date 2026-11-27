<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\CourseAccess;
use App\Support\CourseProgressTracker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnController extends Controller
{
    public function show(Course $course, ?string $lesson = null): View|\Illuminate\Http\RedirectResponse
    {
        abort_unless($course->published, 404);

        $user = auth()->user();
        $redirect = CourseAccess::gate($user, $course);
        if ($redirect) {
            return $redirect;
        }

        $lessons = $course->lessons ?? [];
        abort_if($lessons === [], 404, 'Khóa chưa có bài học.');

        $canTrack = CourseAccess::canTrackProgress($user, $course);
        $student = $canTrack ? $user->student : null;
        $progress = $student ? CourseProgressTracker::enroll($student, $course) : null;

        $lessonId = $lesson
            ?: ($progress ? CourseProgressTracker::nextLessonId($progress, $course) : null)
            ?: (string) ($lessons[0]['id'] ?? '');
        $current = collect($lessons)->first(fn ($l) => (string) ($l['id'] ?? '') === (string) $lessonId);
        abort_unless($current, 404);

        $ids = array_map(fn ($l) => (string) ($l['id'] ?? ''), $lessons);
        $idx = array_search((string) $lessonId, $ids, true);
        $prev = $idx > 0 ? $ids[$idx - 1] : null;
        $next = ($idx !== false && $idx < count($ids) - 1) ? $ids[$idx + 1] : null;

        return view('student.learn', [
            'course' => $course,
            'lessons' => $lessons,
            'current' => $current,
            'lessonId' => (string) $lessonId,
            'progress' => $progress,
            'pct' => $progress ? CourseProgressTracker::percent($progress, $course) : 0,
            'completed' => $progress?->completed_lessons ?? [],
            'prev' => $prev,
            'next' => $next,
            'canTrack' => $canTrack,
            'isGuest' => ! $user,
            'exitUrl' => $canTrack
                ? route('student.learning')
                : route('courses.show', $course),
        ]);
    }

    public function complete(Request $request, Course $course, string $lesson)
    {
        abort_unless($course->published, 404);

        $user = auth()->user();
        abort_unless(CourseAccess::canTrackProgress($user, $course), 403);

        $student = $user->student;

        $data = $request->validate([
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        CourseProgressTracker::markLessonDone($student, $course, $lesson, $data['score'] ?? null);

        $progress = CourseProgressTracker::for($student, $course);
        $next = $progress ? CourseProgressTracker::nextLessonId($progress, $course) : null;

        if ($next) {
            return redirect()
                ->route('student.learn', [$course, $next])
                ->with('success', 'Đã hoàn thành bài học.');
        }

        return redirect()
            ->route('student.learn', [$course, $lesson])
            ->with('success', 'Chúc mừng! Bạn đã hoàn thành khóa học.');
    }
}
