<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\ClassRoom;
use App\Models\Course;
use App\Models\Registration;
use App\Models\Student;
use App\Support\EnrollmentNotifier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $items = AdminList::apply(
            Registration::query()->with(['course', 'classRoom']),
            $request,
            ['full_name', 'phone', 'email', 'village', 'topic']
        )
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $base = Registration::query();
        if (AdminList::trashed($request)) {
            $base->onlyTrashed();
        }
        $counts = [
            'all' => (clone $base)->count(),
            'moi' => (clone $base)->where('status', 'moi')->count(),
            'da-lien-he' => (clone $base)->where('status', 'da-lien-he')->count(),
            'da-xep-lop' => (clone $base)->where('status', 'da-xep-lop')->count(),
            'tu-choi' => (clone $base)->where('status', 'tu-choi')->count(),
        ];

        return view('admin.registrations.index', [
            'items' => $items,
            'status' => $status,
            'counts' => $counts,
            'trashed' => AdminList::trashed($request),
            'trashCount' => Registration::onlyTrashed()->count(),
        ]);
    }


    public function edit(Registration $registration): View
    {
        $registration->load(['course', 'classRoom', 'student']);

        $classes = ClassRoom::query()
            ->with('course')
            ->when($registration->course_id, fn ($q) => $q->where('course_id', $registration->course_id))
            ->where('status', '!=', 'ket-thuc')
            ->orderByDesc('start_date')
            ->get();

        // Nếu chưa có lớp theo khóa đã chọn, vẫn liệt kê lớp đang mở để xếp
        if ($classes->isEmpty()) {
            $classes = ClassRoom::query()
                ->with('course')
                ->where('status', '!=', 'ket-thuc')
                ->orderByDesc('start_date')
                ->get();
        }

        return view('admin.registrations.form', [
            'item' => $registration,
            'courses' => Course::query()->orderBy('title')->get(),
            'classes' => $classes,
        ]);
    }

    public function update(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'status' => ['required', 'in:moi,da-lien-he,da-xep-lop,tu-choi'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'note' => ['nullable', 'string'],
        ]);
        $registration->update($data);

        return redirect()->route('admin.registrations.edit', $registration)->with('success', 'Đã cập nhật đăng ký.');
    }

    public function enroll(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'note' => ['nullable', 'string'],
        ]);

        $class = ClassRoom::query()->with('course')->findOrFail($data['class_id']);

        $capacity = (int) ($class->capacity ?: 0);
        $ids = array_values(array_unique(array_map('intval', $class->student_ids ?? [])));
        if ($capacity > 0 && count($ids) >= $capacity && ! $registration->student_id) {
            return back()->with('error', 'Lớp đã đủ sĩ số ('.$capacity.'). Chọn lớp khác hoặc tăng sức chứa.');
        }

        $student = $this->resolveStudent($registration);
        $wasNew = ! in_array($student->id, $ids, true);
        if ($wasNew) {
            $ids[] = $student->id;
            $class->update(['student_ids' => $ids]);
        }

        $registration->update([
            'status' => 'da-xep-lop',
            'class_id' => $class->id,
            'student_id' => $student->id,
            'course_id' => $class->course_id ?: $registration->course_id,
            'note' => $data['note'] ?? $registration->note,
        ]);

        if ($wasNew) {
            EnrollmentNotifier::notifyMany($class->fresh(['course']), [$student->id]);
        }

        return redirect()
            ->route('admin.registrations.edit', $registration)
            ->with('success', 'Đã duyệt và xếp '.$registration->full_name.' vào lớp '.$class->name.'.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return Registration::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.registrations.index';
    }


    private function resolveStudent(Registration $registration): Student
    {
        if ($registration->student_id) {
            $existing = Student::query()->find($registration->student_id);
            if ($existing) {
                return $existing;
            }
        }

        $phone = preg_replace('/\s+/', '', (string) $registration->phone) ?: null;
        $student = null;
        if ($phone) {
            $student = Student::query()->where('phone', $registration->phone)
                ->orWhere('phone', $phone)
                ->first();
        }

        if (! $student) {
            $student = Student::query()->create([
                'name' => $registration->full_name,
                'birth_year' => $registration->birth_year,
                'village' => $registration->village,
                'phone' => $registration->phone,
                'email' => $registration->email,
                'joined_at' => now(),
            ]);
        } else {
            $student->fill(array_filter([
                'name' => $student->name ?: $registration->full_name,
                'birth_year' => $student->birth_year ?: $registration->birth_year,
                'village' => $student->village ?: $registration->village,
                'email' => $student->email ?: $registration->email,
            ], fn ($v) => filled($v)))->save();
        }

        return $student;
    }
}
