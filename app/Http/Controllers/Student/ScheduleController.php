<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Support\PortalScope;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $classes = PortalScope::studentClasses(auth()->user());
        $classIds = $classes->pluck('id')->all();

        $sessions = $classIds
            ? ClassSession::query()
                ->with('classRoom.course')
                ->whereIn('class_id', $classIds)
                ->whereDate('session_date', '>=', now()->subDays(7))
                ->orderBy('session_date')
                ->limit(60)
                ->get()
            : collect();

        $grouped = $sessions->groupBy(fn ($s) => optional($s->session_date)->format('Y-m-d'));

        return view('student.schedule', [
            'portal' => 'student',
            'grouped' => $grouped,
            'classes' => $classes->keyBy('id'),
        ]);
    }
}
