<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Student;
use App\Support\PortalScope;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(): View
    {
        $classes = PortalScope::teacherClasses(auth()->user());
        $stats = [];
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
            $stats[$class->id] = [
                'sessions' => $sessions->count(),
                'attendance' => $marks ? (int) round(($present / $marks) * 100) : null,
                'students' => count($class->student_ids ?? []),
            ];
        }

        return view('teacher.classes.index', [
            'portal' => 'teacher',
            'classes' => $classes,
            'stats' => $stats,
        ]);
    }

    public function show(ClassRoom $class): View
    {
        $this->authorizeClass($class);
        $ids = array_map('intval', $class->student_ids ?? []);
        $students = $ids
            ? Student::query()->whereIn('id', $ids)->orderBy('name')->get()
            : collect();
        $sessions = ClassSession::query()->where('class_id', $class->id)->orderByDesc('session_date')->get();
        $rates = [];
        foreach ($students as $student) {
            $rates[$student->id] = PortalScope::attendanceRate($sessions, (int) $student->id);
        }

        return view('teacher.classes.show', [
            'portal' => 'teacher',
            'class' => $class->load('course'),
            'students' => $students,
            'sessions' => $sessions,
            'rates' => $rates,
        ]);
    }

    private function authorizeClass(ClassRoom $class): void
    {
        abort_unless(
            (int) $class->teacher_id === (int) auth()->user()->teacher_id,
            403
        );
    }
}
