<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\StudyPlan;
use App\Support\AdminList;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyPlanController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(StudyPlan::query(), $request, ['code', 'title', 'issuer', 'doc_type'])
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->orderByDesc('issue_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.plans.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => StudyPlan::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.plans.form', [
            'item' => new StudyPlan([
                'doc_type' => 'Kế hoạch',
                'published' => true,
                'year' => (int) now()->format('Y'),
                'place' => 'Triệu Phong',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['file_path'] = MediaUpload::store(
            $request,
            'file',
            'ke-hoach',
            null,
            trim(($data['code'] ?? '').' '.($data['title'] ?? ''))
        );
        if ($request->hasFile('file')) {
            $data['file_size'] = round($request->file('file')->getSize() / 1024).' KB';
        }
        StudyPlan::query()->create($data);

        return redirect()->route('admin.plans.index')->with('success', 'Đã thêm kế hoạch.');
    }

    public function edit(StudyPlan $plan): View
    {
        return view('admin.plans.form', ['item' => $plan]);
    }

    public function update(Request $request, StudyPlan $plan)
    {
        $data = $this->data($request);
        $data['file_path'] = MediaUpload::store(
            $request,
            'file',
            'ke-hoach',
            $plan->file_path,
            trim(($data['code'] ?? '').' '.($data['title'] ?? ''))
        );
        if ($request->hasFile('file')) {
            $data['file_size'] = round($request->file('file')->getSize() / 1024).' KB';
        }
        $plan->update($data);

        return redirect()->route('admin.plans.index')->with('success', 'Đã cập nhật kế hoạch.');
    }

    public function destroy(StudyPlan $plan)
    {
        $plan->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return StudyPlan::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.plans.index';
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:80'],
            'title' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'doc_type' => ['nullable', 'string', 'max:80'],
            'issuer' => ['nullable', 'string', 'max:255'],
            'signer_name' => ['nullable', 'string', 'max:120'],
            'signer_title' => ['nullable', 'string', 'max:120'],
            'issue_date' => ['nullable', 'date'],
            'place' => ['nullable', 'string', 'max:120'],
            'summary' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'file' => ['nullable', 'file', 'max:20480'],
        ]);
        $data['published'] = $request->boolean('published');
        $data['doc_type'] = $data['doc_type'] ?: 'Kế hoạch';
        unset($data['file']);
        $data['content'] = \App\Support\HtmlSanitizer::clean($data['content'] ?? '');
        if (isset($data['summary'])) {
            $data['summary'] = trim(strip_tags((string) $data['summary']));
        }

        return $data;
    }
}
