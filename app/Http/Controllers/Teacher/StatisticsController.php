<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\CourseProgress;
use App\Support\CourseProgressTracker;
use App\Support\PortalScope;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $classes = PortalScope::teacherClasses($user);
        $courses = PortalScope::teacherCourses($user);
        $students = PortalScope::teacherStudents($user);
        $rows = [];

        foreach ($courses as $course) {
            $progressList = CourseProgress::query()
                ->where('course_id', $course->id)
                ->whereIn('student_id', $students->pluck('id')->all() ?: [0])
                ->get();
            $pcts = $progressList->map(fn ($p) => CourseProgressTracker::percent($p, $course));
            $rows[] = [
                'title' => $course->title,
                'learners' => $progressList->count(),
                'avgProgress' => $pcts->isNotEmpty() ? (int) round($pcts->avg()) : 0,
                'completed' => $pcts->filter(fn ($p) => $p >= 100)->count(),
            ];
        }

        $classRows = [];
        foreach ($classes as $class) {
            $sessions = ClassSession::query()->where('class_id', $class->id)->get();
            $marks = 0;
            $present = 0;
            foreach ($sessions as $session) {
                foreach ($session->attendance ?? [] as $mark) {
                    $marks++;
                    if (in_array($mark, ['co-mat', 'muon'], true)) {
                        $present++;
                    }
                }
            }
            $classRows[] = [
                'code' => $class->code,
                'name' => $class->name,
                'students' => count($class->student_ids ?? []),
                'sessions' => $sessions->count(),
                'attendance' => $marks ? (int) round(($present / $marks) * 100) : null,
            ];
        }

        return view('teacher.statistics', [
            'portal' => 'teacher',
            'rows' => $rows,
            'classRows' => $classRows,
        ]);
    }
}
