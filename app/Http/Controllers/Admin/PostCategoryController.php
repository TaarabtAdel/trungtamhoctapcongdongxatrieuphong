<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use App\Support\AdminLabels;
use App\Support\AdminList;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostCategoryController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $kind = $this->resolveKind($request);

        $items = AdminList::apply(PostCategory::query(), $request, ['name', 'slug'])
            ->when($kind, fn ($q) => $q->where('kind', $kind))
            ->ordered()
            ->paginate(30)
            ->withQueryString();

        return view('admin.post-categories.index', [
            'items' => $items,
            'kind' => $kind,
            'kindLabels' => AdminLabels::postKinds(),
            'trashed' => AdminList::trashed($request),
            'trashCount' => PostCategory::onlyTrashed()->when($kind, fn ($q) => $q->where('kind', $kind))->count(),
        ]);
    }

    public function create(Request $request): View
    {
        $kind = $this->resolveKind($request) ?: 'tin-tuc';

        return view('admin.post-categories.form', [
            'item' => new PostCategory([
                'kind' => $kind,
                'published' => true,
                'sort_order' => 0,
            ]),
            'kindLabels' => AdminLabels::postKinds(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $item = PostCategory::query()->create($data);

        return redirect()
            ->route('admin.post-categories.index', ['kind' => $item->kind])
            ->with('success', 'Đã thêm danh mục.');
    }

    public function edit(PostCategory $post_category): View
    {
        return view('admin.post-categories.form', [
            'item' => $post_category,
            'kindLabels' => AdminLabels::postKinds(),
        ]);
    }

    public function update(Request $request, PostCategory $post_category)
    {
        $data = $this->validated($request, $post_category);
        $post_category->update($data);

        // Đồng bộ tên hiển thị trên tin đã gắn
        $post_category->posts()->update(['category' => $post_category->name]);

        return redirect()
            ->route('admin.post-categories.index', ['kind' => $post_category->kind])
            ->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(PostCategory $post_category)
    {
        $post_category->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return PostCategory::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.post-categories.index';
    }

    private function resolveKind(Request $request): ?string
    {
        $kind = (string) $request->query('kind', '');

        return in_array($kind, ['tin-tuc', 'thong-bao'], true) ? $kind : null;
    }

    private function validated(Request $request, ?PostCategory $item = null): array
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(['tin-tuc', 'thong-bao'])],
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
