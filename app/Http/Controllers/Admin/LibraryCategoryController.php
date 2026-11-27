<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\LibraryCategory;
use App\Support\AdminList;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryCategoryController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(LibraryCategory::query(), $request, ['name', 'slug', 'external_id'])
            ->ordered()
            ->paginate(30)
            ->withQueryString();

        return view('admin.library-categories.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => LibraryCategory::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.library-categories.form', [
            'item' => new LibraryCategory(['published' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        LibraryCategory::query()->create($this->validated($request));

        return redirect()->route('admin.library-categories.index')->with('success', 'Đã thêm danh mục thư viện.');
    }

    public function edit(LibraryCategory $library_category): View
    {
        return view('admin.library-categories.form', ['item' => $library_category]);
    }

    public function update(Request $request, LibraryCategory $library_category)
    {
        $library_category->update($this->validated($request, $library_category));

        return redirect()->route('admin.library-categories.index')->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(LibraryCategory $library_category)
    {
        $library_category->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return LibraryCategory::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.library-categories.index';
    }

    private function validated(Request $request, ?LibraryCategory $item = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180'],
            'external_id' => ['nullable', 'string', 'max:40'],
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
