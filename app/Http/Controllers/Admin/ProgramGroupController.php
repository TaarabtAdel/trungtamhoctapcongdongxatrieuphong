<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramGroup;
use App\Support\AdminList;
use App\Support\Slugger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramGroupController extends Controller
{
    public function index(Request $request): View
    {
        $items = AdminList::apply(ProgramGroup::query(), $request, ['title', 'short_title', 'slug'])
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(30)
            ->withQueryString();

        return view('admin.program-groups.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('admin.program-groups.form', [
            'item' => new ProgramGroup([
                'icon' => 'school',
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $item = ProgramGroup::query()->create($this->validated($request));

        return redirect()->route('admin.program-groups.index')->with('success', 'Đã thêm nhóm chương trình.');
    }

    public function edit(ProgramGroup $program_group): View
    {
        return view('admin.program-groups.form', ['item' => $program_group]);
    }

    public function update(Request $request, ProgramGroup $program_group)
    {
        $program_group->update($this->validated($request, $program_group));

        return redirect()->route('admin.program-groups.index')->with('success', 'Đã cập nhật nhóm chương trình.');
    }

    public function destroy(ProgramGroup $program_group)
    {
        $program_group->delete();

        return redirect()->route('admin.program-groups.index')->with('success', 'Đã xóa nhóm chương trình.');
    }

    private function validated(Request $request, ?ProgramGroup $item = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'short_title' => ['nullable', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160'],
            'icon' => ['nullable', 'string', 'max:30'],
            'color' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['icon'] = $data['icon'] ?: 'school';
        if (blank($data['slug'] ?? null)) {
            $tmp = new ProgramGroup($data + ['id' => $item?->id]);
            Slugger::assign($tmp, 'title', 'slug', 'nhom');
            $data['slug'] = $tmp->slug;
        }

        return $data;
    }
}
