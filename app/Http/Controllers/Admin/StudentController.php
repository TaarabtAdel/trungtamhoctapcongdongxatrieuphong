<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Support\PortalAccount;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(Student::query(), $request, ['name', 'email', 'village', 'phone'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => Student::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.students.form', ['item' => new Student(['gender' => 'Nam'])]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $password = $data['password'] ?? null;
        unset($data['password'], $data['create_account'], $data['notify_email']);
        $notify = $request->boolean('notify_email', true);

        $student = Student::query()->create($data);

        if ($request->boolean('create_account', true) && filled($student->email)) {
            PortalAccount::syncStudent($student, $password, $notify);
        }

        return redirect()->route('admin.students.index')->with('success', 'Đã thêm học viên.');
    }

    public function edit(Student $student): View
    {
        return view('admin.students.form', ['item' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->data($request, $student);
        $password = $data['password'] ?? null;
        unset($data['password'], $data['create_account'], $data['notify_email']);
        $notify = $request->boolean('notify_email', true);

        $student->update($data);

        if ($request->boolean('create_account', true) && filled($student->email)) {
            PortalAccount::syncStudent($student->fresh(), $password, $notify);
        }

        return redirect()->route('admin.students.index')->with('success', 'Đã cập nhật học viên.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return Student::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.students.index';
    }

    private function data(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable', 'email', 'max:120',
                Rule::unique('students', 'email')->ignore($student?->id),
                Rule::unique('users', 'email')->ignore(
                    $student?->id ? \App\Models\User::query()->where('student_id', $student->id)->value('id') : null
                ),
            ],
            'gender' => ['required', 'in:Nam,Nữ'],
            'birth_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'village' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'joined_at' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
            'create_account' => ['sometimes', 'boolean'],
            'notify_email' => ['sometimes', 'boolean'],
        ]);
    }
}
