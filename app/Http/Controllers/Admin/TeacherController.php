<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Support\PortalAccount;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(Teacher::query(), $request, ['name', 'email', 'title', 'unit', 'phone'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.teachers.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => Teacher::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.form', ['item' => new Teacher]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $password = $data['password'] ?? null;
        unset($data['password'], $data['create_account'], $data['notify_email']);
        $notify = $request->boolean('notify_email', true);

        $teacher = Teacher::query()->create($data);

        if ($request->boolean('create_account', true) && filled($teacher->email)) {
            PortalAccount::syncTeacher($teacher, $password, $notify);
        }

        return redirect()->route('admin.teachers.index')->with('success', 'Đã thêm giáo viên.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.form', ['item' => $teacher]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->data($request, $teacher);
        $password = $data['password'] ?? null;
        unset($data['password'], $data['create_account'], $data['notify_email']);
        $notify = $request->boolean('notify_email', true);

        $teacher->update($data);

        if ($request->boolean('create_account', true) && filled($teacher->email)) {
            PortalAccount::syncTeacher($teacher->fresh(), $password, $notify);
        }

        return redirect()->route('admin.teachers.index')->with('success', 'Đã cập nhật giáo viên.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return Teacher::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.teachers.index';
    }

    private function data(Request $request, ?Teacher $teacher = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable', 'email', 'max:120',
                Rule::unique('teachers', 'email')->ignore($teacher?->id),
                Rule::unique('users', 'email')->ignore(
                    $teacher?->id ? \App\Models\User::query()->where('teacher_id', $teacher->id)->value('id') : null
                ),
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'specialties' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
            'create_account' => ['sometimes', 'boolean'],
            'notify_email' => ['sometimes', 'boolean'],
        ]);
        $data['specialties'] = array_values(array_filter(array_map('trim', explode(',', $data['specialties'] ?? ''))));

        return $data;
    }
}
