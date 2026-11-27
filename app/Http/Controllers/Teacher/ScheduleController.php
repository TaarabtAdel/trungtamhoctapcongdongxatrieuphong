<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Support\PortalScope;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $classes = PortalScope::teacherClasses(auth()->user());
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

        return view('teacher.schedule', [
            'portal' => 'teacher',
            'grouped' => $sessions->groupBy(fn ($s) => optional($s->session_date)->format('Y-m-d')),
        ]);
    }
}
