<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\Course;
use App\Models\ProgramGroup;
use App\Models\Teacher;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $courses = AdminList::apply(Course::query()->with(['teacher', 'programGroup']), $request, ['title', 'slug', 'level'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'trashed' => AdminList::trashed($request),
            'trashCount' => Course::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.courses.form', [
            'course' => new Course([
                'published' => false,
                'mode' => 'truc-tuyen',
                'source' => 'noi-bo',
                'delivery' => 'xep-lop',
                'access' => 'theo-lop',
                'level' => 'Cơ bản',
                'hours' => 8,
                'lessons' => [],
                'objectives' => [],
            ]),
            'teachers' => Teacher::query()->orderBy('name')->get(),
            'groups' => ProgramGroup::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $course = Course::query()->create($this->validated($request));

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Đã tạo khóa học. Tiếp tục biên soạn bài học.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.form', [
            'course' => $course,
            'teachers' => Teacher::query()->orderBy('name')->get(),
            'groups' => ProgramGroup::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validated($request, $course));

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Đã cập nhật khóa học và danh sách bài học.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return Course::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.courses.index';
    }


    private function validated(Request $request, ?Course $course = null): array
    {
        $data = $request->validate([
            'program_group_id' => ['nullable', 'exists:program_groups,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'mode' => ['required', 'in:truc-tuyen,truc-tiep,ket-hop'],
            'source' => ['required', 'in:noi-bo,ngoai'],
            'delivery' => ['required', 'in:tu-hoc,xep-lop'],
            'access' => ['required', 'in:cong-khai,can-dang-nhap,theo-lop'],
            'external_url' => [
                $request->input('source') === 'ngoai' ? 'required' : 'nullable',
                'nullable',
                'url',
                'max:1000',
            ],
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
        ], [
            'title.required' => 'Vui lòng nhập tên khóa học.',
            'mode.required' => 'Vui lòng chọn hình thức học.',
            'mode.in' => 'Hình thức học không hợp lệ.',
            'source.required' => 'Vui lòng chọn nguồn khóa học.',
            'source.in' => 'Nguồn khóa học không hợp lệ.',
            'delivery.required' => 'Vui lòng chọn cách vận hành khóa học.',
            'delivery.in' => 'Cách vận hành không hợp lệ.',
            'access.required' => 'Vui lòng chọn chế độ truy cập.',
            'access.in' => 'Chế độ truy cập không hợp lệ.',
            'external_url.required' => 'Khóa nguồn ngoài bắt buộc có URL đăng ký / học.',
            'external_url.url' => 'URL đăng ký / học ngoài không hợp lệ.',
            'cover_file.image' => 'Ảnh bìa phải là file hình ảnh.',
            'cover_file.max' => 'Ảnh bìa tối đa 5MB.',
        ], [
            'title' => 'tên khóa học',
            'mode' => 'hình thức',
            'source' => 'nguồn khóa học',
            'delivery' => 'cách vận hành',
            'access' => 'chế độ truy cập',
            'external_url' => 'URL đăng ký / học ngoài',
            'program_group_id' => 'nhóm chương trình',
            'teacher_id' => 'giảng viên',
            'cover_file' => 'ảnh bìa',
        ]);

        $data['published'] = $request->boolean('published');
        $data['source'] = $data['source'] ?? 'noi-bo';
        $data['delivery'] = $data['delivery'] ?? 'xep-lop';
        $data['access'] = $data['access'] ?? 'theo-lop';
        if (($data['source'] ?? 'noi-bo') !== 'ngoai') {
            $data['external_url'] = null;
        } elseif (blank($data['external_url'] ?? null)) {
            $data['external_url'] = null;
        }
        // Slug để trống → model Course::saving tự sinh qua Slugger
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        $data['summary'] = \App\Support\HtmlSanitizer::clean($data['summary'] ?? '');
        $data['objectives'] = $this->linesToArray($data['objectives'] ?? '');
        $data['lessons'] = $this->normalizeLessons($data['lessons'] ?? []);
        $data['cover'] = MediaUpload::store(
            $request,
            'cover_file',
            'courses',
            $data['cover'] ?? $course?->cover,
            $data['slug'] ?? $course?->slug ?? $data['title'] ?? null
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
            $row = [
                'id' => $id,
                'title' => $title,
                'type' => $lesson['type'] ?? 'video',
                'duration' => trim((string) ($lesson['duration'] ?? '')),
                'video_url' => trim((string) ($lesson['video_url'] ?? '')),
                'content' => \App\Support\HtmlSanitizer::clean((string) ($lesson['content'] ?? '')),
                'material_url' => trim((string) ($lesson['material_url'] ?? '')),
                'material_name' => trim((string) ($lesson['material_name'] ?? '')),
            ];
            $out[] = array_filter($row, fn ($v) => $v !== null && $v !== '');
            // keep empty content key only if type needs it — actually keep structure consistently
            $out[count($out) - 1] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'type' => $row['type'],
                'duration' => $row['duration'] ?: null,
                'video_url' => $row['video_url'] ?: null,
                'content' => $row['content'] !== '' ? $row['content'] : null,
                'material_url' => $row['material_url'] ?: null,
                'material_name' => $row['material_name'] ?: null,
            ];
        }

        return $out;
    }

    private function linesToArray(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }
}
