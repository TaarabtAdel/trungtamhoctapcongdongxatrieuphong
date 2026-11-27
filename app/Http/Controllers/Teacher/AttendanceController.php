<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Student;
use App\Support\PortalScope;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $classes = PortalScope::teacherClasses($user);
        $classId = $request->integer('class_id') ?: $classes->first()?->id;
        $classIds = $classes->pluck('id')->all();

        $sessions = $classId && in_array($classId, $classIds, true)
            ? ClassSession::query()
                ->where('class_id', $classId)
                ->orderByDesc('session_date')
                ->limit(40)
                ->get()
            : collect();

        return view('teacher.attendance.index', [
            'portal' => 'teacher',
            'classes' => $classes,
            'classId' => $classId,
            'sessions' => $sessions,
        ]);
    }

    public function edit(ClassSession $session): View
    {
        $this->authorizeSession($session);
        $class = $session->classRoom;
        $ids = array_map('intval', $class?->student_ids ?? []);
        $students = $ids
            ? Student::query()->whereIn('id', $ids)->orderBy('name')->get()
            : collect();

        return view('teacher.attendance.edit', [
            'portal' => 'teacher',
            'session' => $session->load('classRoom.course'),
            'students' => $students,
        ]);
    }

    public function update(Request $request, ClassSession $session)
    {
        $this->authorizeSession($session);
        $data = $request->validate([
            'topic' => ['nullable', 'string', 'max:255'],
            'attendance' => ['nullable', 'array'],
            'attendance.*' => ['in:co-mat,vang,muon'],
        ]);

        $normalized = [];
        foreach ($data['attendance'] ?? [] as $sid => $mark) {
            $normalized[(int) $sid] = $mark;
        }

        $session->update([
            'topic' => $data['topic'] ?? $session->topic,
            'attendance' => $normalized,
        ]);

        return redirect()
            ->route('teacher.attendance.index', ['class_id' => $session->class_id])
            ->with('success', 'Đã lưu điểm danh.');
    }

    private function authorizeSession(ClassSession $session): void
    {
        $class = $session->classRoom;
        abort_unless(
            $class && (int) $class->teacher_id === (int) auth()->user()->teacher_id,
            403
        );
    }
}
