<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(StaffMember::query(), $request, ['name', 'position', 'phone', 'group_key'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.staff.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => StaffMember::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.staff.form', ['item' => new StaffMember(['group_key' => 'can-bo'])]);
    }

    public function store(Request $request)
    {
        StaffMember::query()->create($this->data($request));

        return redirect()->route('admin.staff.index')->with('success', 'Đã thêm nhân sự.');
    }

    public function edit(StaffMember $staff): View
    {
        return view('admin.staff.form', ['item' => $staff]);
    }

    public function update(Request $request, StaffMember $staff)
    {
        $staff->update($this->data($request));

        return redirect()->route('admin.staff.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(StaffMember $staff)
    {
        $staff->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return StaffMember::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.staff.index';
    }


    private function data(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'duty' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'group_key' => ['required', 'in:ban-giam-doc,can-bo,bao-cao-vien'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
