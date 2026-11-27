<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Support\PortalScope;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = PortalScope::teacherStudents(auth()->user());
        $q = trim((string) $request->input('q', ''));
        if ($q !== '') {
            $like = mb_strtolower($q);
            $students = $students->filter(function ($s) use ($like) {
                $hay = mb_strtolower($s->name.' '.$s->village.' '.$s->phone);

                return str_contains($hay, $like);
            })->values();
        }

        $classes = PortalScope::teacherClasses(auth()->user());
        $classMap = [];
        foreach ($classes as $class) {
            foreach ($class->student_ids ?? [] as $sid) {
                $classMap[(int) $sid][] = $class->code;
            }
        }

        return view('teacher.students.index', [
            'portal' => 'teacher',
            'students' => $students,
            'classMap' => $classMap,
            'q' => $q,
        ]);
    }
}
