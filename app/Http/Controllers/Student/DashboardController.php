<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Support\CourseProgressTracker;
use App\Support\PortalScope;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $student = $user->student;
        $classes = PortalScope::studentClasses($user);
        $courseIds = $classes->pluck('course_id')->filter()->unique()->values();

        $progressRows = $student
            ? CourseProgress::query()->where('student_id', $student->id)->get()->keyBy('course_id')
            : collect();

        $courses = $courseIds->isNotEmpty()
            ? Course::query()->whereIn('id', $courseIds)->get()->keyBy('id')
            : collect();

        // Học tiếp: khóa có progress chưa 100% hoặc khóa lớp đang học
        $continue = null;
        foreach ($progressRows as $courseId => $progress) {
            $course = $courses->get($courseId) ?: Course::query()->find($courseId);
            if (! $course) {
                continue;
            }
            $pct = CourseProgressTracker::percent($progress, $course);
            $next = CourseProgressTracker::nextLessonId($progress, $course);
            if ($pct < 100 && $next) {
                $continue = compact('course', 'progress', 'pct', 'next');
                break;
            }
        }
        if (! $continue) {
            foreach ($classes as $class) {
                $course = $class->course;
                if (! $course || ! $student) {
                    continue;
                }
                $progress = $progressRows->get($course->id) ?: CourseProgressTracker::enroll($student, $course);
                $pct = CourseProgressTracker::percent($progress, $course);
                $next = CourseProgressTracker::nextLessonId($progress, $course) ?: (($course->lessons[0]['id'] ?? null));
                if ($next) {
                    $continue = ['course' => $course, 'progress' => $progress, 'pct' => $pct, 'next' => (string) $next];
                    break;
                }
            }
        }

        $completedCourses = 0;
        $scoreSum = 0;
        $scoreCount = 0;
        foreach ($progressRows as $courseId => $progress) {
            $course = $courses->get($courseId) ?: Course::query()->find($courseId);
            if ($course && CourseProgressTracker::percent($progress, $course) >= 100) {
                $completedCourses++;
            }
            $avg = CourseProgressTracker::averageScore($progress);
            if ($avg !== null) {
                $scoreSum += $avg;
                $scoreCount++;
            }
        }

        $classIds = $classes->pluck('id')->all();
        $pastSessions = $classIds
            ? ClassSession::query()->whereIn('class_id', $classIds)->whereDate('session_date', '<=', now())->get()
            : collect();
        $attendancePct = $student
            ? PortalScope::attendanceRate($pastSessions, (int) $student->id)
            : null;

        $upcoming = PortalScope::upcomingSessionsForClasses($classes, 6);

        $firstName = $student?->name
            ? collect(preg_split('/\s+/', trim($student->name)))->last()
            : ($user->displayLabel());

        return view('student.dashboard', [
            'portal' => 'student',
            'student' => $student,
            'firstName' => $firstName,
            'continue' => $continue,
            'stats' => [
                'enrolled' => $progressRows->count() ?: $courseIds->count(),
                'completed' => $completedCourses,
                'avgScore' => $scoreCount ? round($scoreSum / $scoreCount) : null,
                'attendance' => $attendancePct,
            ],
            'upcoming' => $upcoming,
            'classes' => $classes,
        ]);
    }
}
