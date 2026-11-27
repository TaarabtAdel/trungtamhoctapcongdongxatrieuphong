<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\ExemplaryPerson;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExemplaryController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(ExemplaryPerson::query(), $request, ['name', 'category', 'village', 'headline'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.exemplary.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => ExemplaryPerson::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.exemplary.form', ['item' => new ExemplaryPerson]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['avatar'] = MediaUpload::store(
            $request,
            'avatar_file',
            'guong-hoc-tap',
            null,
            $data['name'] ?? null
        );
        ExemplaryPerson::query()->create($data);

        return redirect()->route('admin.exemplary.index')->with('success', 'Đã thêm gương học tập.');
    }

    public function edit(ExemplaryPerson $exemplary): View
    {
        return view('admin.exemplary.form', ['item' => $exemplary]);
    }

    public function update(Request $request, ExemplaryPerson $exemplary)
    {
        $data = $this->data($request);
        $data['avatar'] = MediaUpload::store(
            $request,
            'avatar_file',
            'guong-hoc-tap',
            $exemplary->avatar,
            $data['name'] ?? null
        );
        $exemplary->update($data);

        return redirect()->route('admin.exemplary.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(ExemplaryPerson $exemplary)
    {
        $exemplary->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return ExemplaryPerson::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.exemplary.index';
    }


    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'village' => ['nullable', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:255'],
            'story' => ['nullable', 'string'],
            'achievements' => ['nullable', 'string'],
            'avatar_file' => ['nullable', 'image', 'max:5120'],
        ]);
        $data['story'] = \App\Support\HtmlSanitizer::clean($data['story'] ?? '');
        $data['achievements'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['achievements'] ?? ''))));
        unset($data['avatar_file']);

        return $data;
    }
}
