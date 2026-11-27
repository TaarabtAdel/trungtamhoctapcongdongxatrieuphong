<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\Course;
use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(LibraryItem::query()->with('category'), $request, ['title', 'author', 'type', 'format'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.library.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => LibraryItem::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.library.form', [
            'item' => new LibraryItem(['type' => 'ebook']),
            'courses' => Course::query()->orderBy('title')->get(),
            'categories' => LibraryCategory::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request)
    {
        LibraryItem::query()->create($this->data($request));

        return redirect()->route('admin.library.index')->with('success', 'Đã thêm học liệu.');
    }

    public function edit(LibraryItem $library): View
    {
        return view('admin.library.form', [
            'item' => $library,
            'courses' => Course::query()->orderBy('title')->get(),
            'categories' => LibraryCategory::query()->ordered()->get(),
        ]);
    }

    public function update(Request $request, LibraryItem $library)
    {
        $library->update($this->data($request, $library));

        return redirect()->route('admin.library.index')->with('success', 'Đã cập nhật học liệu.');
    }

    public function destroy(LibraryItem $library)
    {
        $library->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return LibraryItem::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.library.index';
    }

    private function data(Request $request, ?LibraryItem $item = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ebook,video,audio,infographic,album,guide'],
            'library_category_id' => ['nullable', 'exists:library_categories,id'],
            'group_slug' => ['nullable', 'string', 'max:80'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'format' => ['nullable', 'string', 'max:80'],
            'author' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'file' => ['nullable', 'file', 'max:51200'],
        ]);
        $data['description'] = \App\Support\HtmlSanitizer::clean($data['description'] ?? '');
        if (! empty($data['library_category_id'])) {
            $cat = LibraryCategory::query()->find($data['library_category_id']);
            if ($cat) {
                $data['group_slug'] = $cat->slug;
            }
        }

        $currentPath = $item?->file_path;
        $data['file_path'] = MediaUpload::store(
            $request,
            'file',
            'thu-vien',
            $currentPath,
            $data['title'] ?? null
        );
        if ($request->hasFile('file')) {
            $data['file_size'] = round($request->file('file')->getSize() / 1024).' KB';
        } elseif ($item) {
            unset($data['file_path']); // giữ nguyên file cũ
        } else {
            unset($data['file_path']);
        }
        unset($data['file']);

        return $data;
    }
}
