<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ProgramGroup;
use App\Models\Teacher;
use App\Support\MediaUpload;
use App\Support\PortalScope;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('teacher.courses.index', [
            'portal' => 'teacher',
            'courses' => PortalScope::teacherCourses(auth()->user()),
        ]);
    }

    public function edit(Course $course): View
    {
        $this->authorizeCourse($course);

        return view('teacher.courses.form', [
            'portal' => 'teacher',
            'course' => $course,
            'teachers' => Teacher::query()->where('id', auth()->user()->teacher_id)->get(),
            'groups' => ProgramGroup::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeCourse($course);
        $course->update($this->validated($request, $course));

        return redirect()
            ->route('teacher.courses.edit', $course)
            ->with('success', 'Đã cập nhật khóa học và bài giảng.');
    }

    private function authorizeCourse(Course $course): void
    {
        abort_unless(
            (int) $course->teacher_id === (int) auth()->user()->teacher_id,
            403
        );
    }

    private function validated(Request $request, Course $course): array
    {
        $data = $request->validate([
            'program_group_id' => ['nullable', 'exists:program_groups,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'mode' => ['required', 'in:truc-tuyen,truc-tiep,ket-hop'],
            'delivery' => ['required', 'in:tu-hoc,xep-lop'],
            'access' => ['required', 'in:cong-khai,can-dang-nhap,theo-lop'],
            'level' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:120'],
            'hours' => ['nullable', 'integer', 'min:0'],
            'cover' => ['nullable', 'string', 'max:500'],
            'cover_file' => ['nullable', 'image', 'max:5120'],
            'summary' => ['nullable', 'string'],
            'objectives' => ['nullable', 'string'],
            'published' => ['sometimes', 'boolean'],
            'lessons' => ['nullable', 'array'],
            'lessons.*.id' => ['nullable', 'string', 'max:64'],
            'lessons.*.title' => ['nullable', 'string', 'max:255'],
            'lessons.*.type' => ['nullable', 'in:video,document,reading,quiz'],
            'lessons.*.duration' => ['nullable', 'string', 'max:80'],
            'lessons.*.video_url' => ['nullable', 'string', 'max:1000'],
            'lessons.*.content' => ['nullable', 'string'],
            'lessons.*.material_url' => ['nullable', 'string', 'max:1000'],
            'lessons.*.material_name' => ['nullable', 'string', 'max:255'],
        ]);

        $data['teacher_id'] = auth()->user()->teacher_id;
        $data['published'] = $request->boolean('published');
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']).'-'.$course->id;
        $data['summary'] = \App\Support\HtmlSanitizer::clean($data['summary'] ?? '');
        $data['objectives'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['objectives'] ?? '') ?: [])));
        $data['lessons'] = $this->normalizeLessons($data['lessons'] ?? []);
        $data['cover'] = MediaUpload::store(
            $request,
            'cover_file',
            'courses',
            $data['cover'] ?? $course->cover,
            $data['slug'] ?? $data['title'] ?? null
        );
        unset($data['cover_file']);

        return $data;
    }

    private function normalizeLessons(array $lessons): array
    {
        $out = [];
        foreach (array_values($lessons) as $i => $lesson) {
            $title = trim((string) ($lesson['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $id = trim((string) ($lesson['id'] ?? ''));
            if ($id === '') {
                $id = 'l'.($i + 1).'-'.Str::lower(Str::random(4));
            }
            $out[] = [
                'id' => $id,
                'title' => $title,
                'type' => $lesson['type'] ?? 'video',
                'duration' => trim((string) ($lesson['duration'] ?? '')) ?: null,
                'video_url' => trim((string) ($lesson['video_url'] ?? '')) ?: null,
                'content' => (($c = \App\Support\HtmlSanitizer::clean((string) ($lesson['content'] ?? ''))) !== '') ? $c : null,
                'material_url' => trim((string) ($lesson['material_url'] ?? '')) ?: null,
                'material_name' => trim((string) ($lesson['material_name'] ?? '')) ?: null,
            ];
        }

        return $out;
    }
}
