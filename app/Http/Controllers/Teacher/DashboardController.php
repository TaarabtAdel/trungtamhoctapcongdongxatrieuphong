<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\CourseProgress;
use App\Support\CourseProgressTracker;
use App\Support\PortalScope;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $classes = PortalScope::teacherClasses($user);
        $students = PortalScope::teacherStudents($user);
        $courses = PortalScope::teacherCourses($user);
        $classIds = $classes->pluck('id')->all();

        $sessions = $classIds
            ? ClassSession::query()->whereIn('class_id', $classIds)->get()
            : collect();

        $pendingAttendance = $sessions
            ->filter(fn ($s) => optional($s->session_date)->lte(now()) && empty($s->attendance))
            ->sortByDesc('session_date')
            ->take(5)
            ->values();

        $upcoming = PortalScope::upcomingSessionsForClasses($classes, 6);

        $lessonCount = $courses->sum(fn ($c) => count($c->lessons ?? []));

        $attendanceMarks = 0;
        $attendancePresent = 0;
        foreach ($sessions as $session) {
            foreach ($session->attendance ?? [] as $mark) {
                $attendanceMarks++;
                if (in_array($mark, ['co-mat', 'muon'], true)) {
                    $attendancePresent++;
                }
            }
        }
        $avgAttendance = $attendanceMarks > 0
            ? (int) round(($attendancePresent / $attendanceMarks) * 100)
            : null;

        $courseProgressAvg = null;
        if ($courses->isNotEmpty() && $students->isNotEmpty()) {
            $pcts = [];
            foreach ($courses as $course) {
                $rows = CourseProgress::query()
                    ->where('course_id', $course->id)
                    ->whereIn('student_id', $students->pluck('id'))
                    ->get();
                foreach ($rows as $row) {
                    $pcts[] = CourseProgressTracker::percent($row, $course);
                }
            }
            if ($pcts) {
                $courseProgressAvg = (int) round(array_sum($pcts) / count($pcts));
            }
        }

        return view('teacher.dashboard', [
            'portal' => 'teacher',
            'teacher' => $user->teacher,
            'stats' => [
                'classes' => $classes->count(),
                'students' => $students->count(),
                'courses' => $courses->count(),
                'lessons' => $lessonCount,
                'attendance' => $avgAttendance,
                'progress' => $courseProgressAvg,
            ],
            'pendingAttendance' => $pendingAttendance,
            'upcoming' => $upcoming,
            'classes' => $classes,
        ]);
    }
}
