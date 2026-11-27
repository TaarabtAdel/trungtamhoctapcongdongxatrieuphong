<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Support\AdminList;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $pages = AdminList::apply(Page::query(), $request, ['title', 'slug', 'path', 'key'])
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'trashed' => AdminList::trashed($request),
            'trashCount' => Page::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page([
                'body_type' => 'html',
                'published' => true,
                'is_system' => false,
                'sort_order' => 100,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request, null);
        $data['is_system'] = false;
        $page = Page::query()->create($data);
        $this->syncLegacySetting($page->fresh());

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Đã thêm trang.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->data($request, $page);
        unset($data['is_system'], $data['key']);
        if ($page->is_system) {
            unset($data['slug']);
        }
        $page->update($data);
        $this->syncLegacySetting($page->fresh());

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Đã cập nhật trang.');
    }

    public function destroy(Page $page)
    {
        if ($page->is_system) {
            return redirect()
                ->route('admin.pages.index')
                ->with('error', 'Không thể xóa trang hệ thống.');
        }

        $page->delete();

        return $this->movedToTrash();
    }

    public function forceDestroy(int $id)
    {
        $page = Page::withTrashed()->findOrFail($id);
        if ($page->is_system) {
            return redirect()
                ->route('admin.pages.index', ['trashed' => 1])
                ->with('error', 'Không thể xóa trang hệ thống.');
        }

        $page->forceDelete();

        return redirect()
            ->route('admin.pages.index', ['trashed' => 1])
            ->with('success', 'Đã xóa vĩnh viễn.');
    }

    protected function trashModelClass(): string
    {
        return Page::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.pages.index';
    }

    private function data(Request $request, ?Page $page): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:160'],
            'path' => ['nullable', 'string', 'max:255'],
            'body_type' => ['required', 'in:html,links'],
            'content' => ['nullable', 'string'],
            'links_text' => ['nullable', 'string'],
            'published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['published'] = $request->boolean('published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (($data['body_type'] ?? 'html') === 'links') {
            $data['links'] = $this->parseLinks($data['links_text'] ?? '');
            $data['content'] = null;
        } else {
            $data['content'] = HtmlSanitizer::clean($data['content'] ?? '');
            $data['links'] = null;
        }

        unset($data['links_text']);

        if ($page?->is_system) {
            unset($data['slug']);
        }

        return $data;
    }

    /** @return list<array{title:string,url:string,blurb:string}> */
    private function parseLinks(string $raw): array
    {
        $links = [];
        foreach (preg_split("/\r\n|\n|\r/", $raw) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) < 2 || $parts[0] === '' || $parts[1] === '') {
                continue;
            }
            $links[] = [
                'title' => $parts[0],
                'url' => $parts[1],
                'blurb' => $parts[2] ?? '',
            ];
        }

        return $links;
    }

    private function syncLegacySetting(Page $page): void
    {
        $map = [
            'about' => 'about_html',
            'plan_intro' => 'plan_html',
            'lifelong' => 'lifelong_html',
            'links' => 'quick_links',
        ];
        $field = $map[$page->key ?? ''] ?? null;
        if (! $field) {
            return;
        }

        $setting = SiteSetting::current();
        if ($field === 'quick_links') {
            $setting->update(['quick_links' => $page->links ?: []]);
        } else {
            $setting->update([$field => $page->content]);
        }
    }
}
