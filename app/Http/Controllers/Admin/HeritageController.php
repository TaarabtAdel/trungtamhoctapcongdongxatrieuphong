<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Support\MediaUpload;
use App\Models\HeritageSite;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeritageController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $sites = AdminList::apply(HeritageSite::query(), $request, ['name', 'location', 'rank', 'kind', 'code', 'managed_by'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.heritage.index', [
            'sites' => $sites,
            'trashed' => AdminList::trashed($request),
            'trashCount' => HeritageSite::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.heritage.form', ['site' => new HeritageSite]);
    }

    public function store(Request $request)
    {
        HeritageSite::query()->create($this->validated($request, null));

        return redirect()->route('admin.heritage.index')->with('success', 'Đã thêm di tích.');
    }

    public function edit(HeritageSite $heritageSite): View
    {
        return view('admin.heritage.form', ['site' => $heritageSite]);
    }

    public function update(Request $request, HeritageSite $heritageSite)
    {
        $heritageSite->update($this->validated($request, $heritageSite));

        return redirect()->route('admin.heritage.index')->with('success', 'Đã cập nhật di tích.');
    }

    public function destroy(HeritageSite $heritageSite)
    {
        $heritageSite->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return HeritageSite::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.heritage.index';
    }


    private function validated(Request $request, ?HeritageSite $site = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'rank' => ['nullable', 'string', 'max:80'],
            'kind' => ['nullable', 'string', 'max:80'],
            'decision' => ['nullable', 'string', 'max:160'],
            'managed_by' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'cover_file' => ['nullable', 'image', 'max:5120'],
            'summary' => ['nullable', 'string'],
            'note' => ['nullable', 'string'],
            'article' => ['nullable', 'string'],
            'visit_tips' => ['nullable', 'string'],
        ]);

        $article = \App\Support\HtmlSanitizer::clean($data['article'] ?? '');
        $data['article'] = $article !== '' ? [$article] : [];
        $data['summary'] = strip_tags((string) ($data['summary'] ?? ''));
        $data['note'] = strip_tags((string) ($data['note'] ?? ''));
        $data['visit_tips'] = $this->linesToArray($data['visit_tips'] ?? '');
        $data['sort_order'] = (int) ($data['sort_order'] ?? $site?->sort_order ?? 0);
        unset($data['cover_file']);

        $data['cover_image'] = MediaUpload::store(
            $request,
            'cover_file',
            'heritage',
            $site?->cover_image,
            $data['name'] ?? $site?->name
        );

        return $data;
    }

    private function linesToArray(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}