<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(ClassSession::query()->with('classRoom'), $request, ['topic'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.sessions.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => ClassSession::onlyTrashed()->count(),
        ]);
    }


    public function create(Request $request): View
    {
        $classId = $request->integer('class_id') ?: null;
        $class = $classId ? ClassRoom::query()->find($classId) : null;
        $students = $class
            ? Student::query()->whereIn('id', $class->student_ids ?? [])->orderBy('name')->get()
            : collect();

        return view('admin.sessions.form', [
            'item' => new ClassSession(['class_id' => $classId, 'session_date' => now()->toDateString()]),
            'classes' => ClassRoom::query()->orderBy('name')->get(),
            'students' => $students,
            'returnClassId' => $classId,
        ]);
    }

    public function store(Request $request)
    {
        $session = ClassSession::query()->create($this->data($request));

        if ($request->filled('return_class_id')) {
            return redirect()
                ->route('admin.classes.edit', ['class' => $request->integer('return_class_id'), 'tab' => 'diem-danh'])
                ->with('success', 'Đã tạo buổi điểm danh.');
        }

        return redirect()->route('admin.sessions.index')->with('success', 'Đã tạo buổi học.');
    }

    public function edit(ClassSession $session): View
    {
        $class = $session->classRoom;
        $students = Student::query()->whereIn('id', $class?->student_ids ?? [])->orderBy('name')->get();

        return view('admin.sessions.form', [
            'item' => $session,
            'classes' => ClassRoom::query()->orderBy('name')->get(),
            'students' => $students,
            'returnClassId' => $session->class_id,
        ]);
    }

    public function update(Request $request, ClassSession $session)
    {
        $session->update($this->data($request));

        if ($request->filled('return_class_id')) {
            return redirect()
                ->route('admin.classes.edit', ['class' => $request->integer('return_class_id'), 'tab' => 'diem-danh'])
                ->with('success', 'Đã cập nhật điểm danh.');
        }

        return redirect()->route('admin.sessions.index')->with('success', 'Đã cập nhật điểm danh.');
    }

    public function destroy(ClassSession $session)
    {
        $session->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return ClassSession::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.sessions.index';
    }


    private function data(Request $request): array
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'session_date' => ['required', 'date'],
            'topic' => ['nullable', 'string', 'max:255'],
            'attendance' => ['nullable', 'array'],
            'attendance.*' => ['in:co-mat,vang,muon'],
        ]);

        // Normalize attendance keys to int student ids
        if (! empty($data['attendance'])) {
            $normalized = [];
            foreach ($data['attendance'] as $sid => $mark) {
                $normalized[(int) $sid] = $mark;
            }
            $data['attendance'] = $normalized;
        }

        return $data;
    }
}
