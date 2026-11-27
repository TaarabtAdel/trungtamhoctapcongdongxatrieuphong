<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\ClassRoom;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassRoomController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(ClassRoom::query()->with(['course', 'teacher']), $request, ['code', 'name', 'location'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.classes.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => ClassRoom::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.classes.form', $this->formData(
            new ClassRoom(['status' => 'sap-mo', 'mode' => 'ket-hop', 'capacity' => 30, 'weekdays' => [2, 4]])
        ));
    }

    public function store(Request $request)
    {
        $class = ClassRoom::query()->create($this->data($request));

        return redirect()
            ->route('admin.classes.edit', $class)
            ->with('success', 'Đã tạo lớp học. Tiếp tục quản lý học viên và lịch học.');
    }

    public function edit(ClassRoom $class): View
    {
        $class->load(['course', 'teacher']);

        return view('admin.classes.form', $this->formData($class));
    }

    public function update(Request $request, ClassRoom $class)
    {
        $class->update($this->data($request));
        $tab = $request->input('_tab', 'thong-tin');

        return redirect()
            ->route('admin.classes.edit', ['class' => $class, 'tab' => $tab])
            ->with('success', 'Đã cập nhật lớp học.');
    }

    public function destroy(ClassRoom $class)
    {
        $class->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return ClassRoom::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.classes.index';
    }


    public function addStudents(Request $request, ClassRoom $class)
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['integer', 'exists:students,id'],
        ]);

        $ids = array_values(array_unique(array_map('intval', array_merge(
            $class->student_ids ?? [],
            $data['student_ids']
        ))));

        $capacity = (int) ($class->capacity ?: 30);
        if (count($ids) > $capacity) {
            return back()
                ->withInput()
                ->with('error', "Sĩ số tối đa {$capacity}. Hiện còn ".max(0, $capacity - count($class->student_ids ?? [])).' chỗ trống.');
        }

        $added = array_values(array_diff(
            array_map('intval', $data['student_ids']),
            array_map('intval', $class->student_ids ?? [])
        ));

        $class->update(['student_ids' => $ids]);

        if ($added !== []) {
            \App\Support\EnrollmentNotifier::notifyMany($class->fresh(['course']), $added);
        }

        return redirect()
            ->route('admin.classes.edit', ['class' => $class, 'tab' => 'hoc-vien'])
            ->with('success', 'Đã thêm '.count($data['student_ids']).' học viên vào lớp.');
    }

    public function removeStudent(ClassRoom $class, Student $student)
    {
        $ids = array_values(array_filter(
            array_map('intval', $class->student_ids ?? []),
            fn (int $id) => $id !== (int) $student->id
        ));
        $class->update(['student_ids' => $ids]);

        return redirect()
            ->route('admin.classes.edit', ['class' => $class, 'tab' => 'hoc-vien'])
            ->with('success', 'Đã xóa học viên khỏi lớp.');
    }

    private function formData(ClassRoom $item): array
    {
        $classStudents = collect();
        $sessions = collect();
        $scheduleDates = [];
        $progressByStudent = collect();
        $attendanceStats = [];
        $availableStudents = collect();

        if ($item->exists) {
            $ids = array_map('intval', $item->student_ids ?? []);
            $classStudents = $ids
                ? Student::query()->whereIn('id', $ids)->orderBy('name')->get()
                : collect();

            $availableStudents = Student::query()
                ->when($ids, fn ($q) => $q->whereNotIn('id', $ids))
                ->orderBy('name')
                ->get();

            $sessions = ClassSession::query()
                ->where('class_id', $item->id)
                ->orderByDesc('session_date')
                ->limit(50)
                ->get();

            $scheduleDates = $this->buildScheduleDates($item);

            if ($item->course_id && $ids) {
                $progressByStudent = CourseProgress::query()
                    ->where('course_id', $item->course_id)
                    ->whereIn('student_id', $ids)
                    ->get()
                    ->keyBy('student_id');
            }

            $attendanceStats = $this->buildAttendanceStats($classStudents, $sessions);
        }

        return [
            'item' => $item,
            'courses' => Course::query()->orderBy('title')->get(),
            'teachers' => Teacher::query()->orderBy('name')->get(),
            'students' => Student::query()->orderBy('name')->get(),
            'availableStudents' => $availableStudents,
            'classStudents' => $classStudents,
            'sessions' => $sessions,
            'scheduleDates' => $scheduleDates,
            'progressByStudent' => $progressByStudent,
            'attendanceStats' => $attendanceStats,
            'activeTab' => request('tab', 'thong-tin'),
            'lessonCount' => count($item->course?->lessons ?? []),
        ];
    }

    private function buildScheduleDates(ClassRoom $class): array
    {
        if (! $class->start_date || ! $class->end_date || empty($class->weekdays)) {
            return [];
        }

        $weekdays = array_map('intval', $class->weekdays);
        $dates = [];
        $cursor = $class->start_date->copy()->startOfDay();
        $end = $class->end_date->copy()->startOfDay();

        while ($cursor->lte($end) && count($dates) < 60) {
            if (in_array($cursor->dayOfWeek, $weekdays, true)) {
                $dates[] = $cursor->copy();
            }
            $cursor->addDay();
        }

        return $dates;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Student>  $students
     * @param  \Illuminate\Support\Collection<int, ClassSession>  $sessions
     */
    private function buildAttendanceStats($students, $sessions): array
    {
        $stats = [];
        $total = $sessions->count();
        foreach ($students as $student) {
            $present = 0;
            $late = 0;
            $absent = 0;
            foreach ($sessions as $session) {
                $mark = $session->attendance[$student->id]
                    ?? $session->attendance[(string) $student->id]
                    ?? null;
                if ($mark === 'co-mat') {
                    $present++;
                } elseif ($mark === 'muon') {
                    $late++;
                } elseif ($mark === 'vang') {
                    $absent++;
                }
            }
            $stats[$student->id] = [
                'present' => $present,
                'late' => $late,
                'absent' => $absent,
                'total' => $total,
                'rate' => $total > 0 ? round((($present + $late) / $total) * 100) : null,
            ];
        }

        return $stats;
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'code' => ['required', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:255'],
            'mode' => ['required', 'in:truc-tuyen,truc-tiep,ket-hop'],
            'location' => ['nullable', 'string', 'max:255'],
            'online_link' => ['nullable', 'string', 'max:500'],
            'weekdays' => ['nullable', 'array'],
            'weekdays.*' => ['integer', 'min:0', 'max:6'],
            'start_time' => ['nullable', 'string', 'max:5'],
            'end_time' => ['nullable', 'string', 'max:5'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:sap-mo,dang-hoc,ket-thuc'],
        ]);
        $data['weekdays'] = array_map('intval', $data['weekdays'] ?? []);
        // Danh sách học viên quản lý riêng (add/remove), không ghi đè khi lưu thông tin lớp.

        return $data;
    }
}
