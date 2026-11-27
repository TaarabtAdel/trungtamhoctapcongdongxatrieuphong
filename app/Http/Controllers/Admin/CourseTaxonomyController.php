<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseTaxonomy;
use App\Support\AdminList;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseTaxonomyController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $kind = $this->resolveKind($request) ?: CourseTaxonomy::KIND_SUBJECT;

        $items = AdminList::apply(CourseTaxonomy::query(), $request, ['name', 'slug'])
            ->ofKind($kind)
            ->ordered()
            ->paginate(30)
            ->withQueryString();

        return view('admin.course-taxonomies.index', [
            'items' => $items,
            'kind' => $kind,
            'kindLabels' => CourseTaxonomy::kindLabels(),
            'trashed' => AdminList::trashed($request),
            'trashCount' => CourseTaxonomy::onlyTrashed()->ofKind($kind)->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $kind = $this->resolveKind($request) ?: CourseTaxonomy::KIND_SUBJECT;

        return view('admin.course-taxonomies.form', [
            'item' => new CourseTaxonomy([
                'kind' => $kind,
                'published' => true,
                'sort_order' => 0,
            ]),
            'kindLabels' => CourseTaxonomy::kindLabels(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = CourseTaxonomy::query()->create($data);

        return redirect()
            ->route('admin.course-taxonomies.index', ['kind' => $item->kind])
            ->with('success', 'Đã thêm phân loại.');
    }

    public function edit(CourseTaxonomy $course_taxonomy): View
    {
        return view('admin.course-taxonomies.form', [
            'item' => $course_taxonomy,
            'kindLabels' => CourseTaxonomy::kindLabels(),
        ]);
    }

    public function update(Request $request, CourseTaxonomy $course_taxonomy)
    {
        $oldName = $course_taxonomy->name;
        $data = $this->validated($request, $course_taxonomy);
        $course_taxonomy->update($data);

        if ($oldName !== $course_taxonomy->name) {
            $column = $course_taxonomy->kind === CourseTaxonomy::KIND_LEVEL ? 'level' : 'subject';
            Course::query()->where($column, $oldName)->update([$column => $course_taxonomy->name]);
        }

        return redirect()
            ->route('admin.course-taxonomies.index', ['kind' => $course_taxonomy->kind])
            ->with('success', 'Đã cập nhật phân loại.');
    }

    public function destroy(CourseTaxonomy $course_taxonomy)
    {
        $course_taxonomy->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return CourseTaxonomy::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.course-taxonomies.index';
    }

    private function resolveKind(Request $request): ?string
    {
        $kind = (string) $request->query('kind', '');

        return array_key_exists($kind, CourseTaxonomy::kindLabels()) ? $kind : null;
    }

    private function validated(Request $request, ?CourseTaxonomy $item = null): array
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(array_keys(CourseTaxonomy::kindLabels()))],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published' => ['sometimes', 'boolean'],
        ]);

        $data['published'] = $request->boolean('published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        return $data;
    }
}
