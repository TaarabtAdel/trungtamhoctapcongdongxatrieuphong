<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $items = AdminList::apply(User::query(), $request, ['name', 'email', 'display_name', 'phone'])
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'items' => $items,
            'trashed' => AdminList::trashed($request),
            'trashCount' => User::onlyTrashed()->count(),
        ]);
    }


    public function create(): View
    {
        return view('admin.users.form', ['item' => new User(['role' => 'admin'])]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['password'] = Hash::make($data['password']);
        User::query()->create($data);

        return redirect()->route('admin.users.index')->with('success', 'Đã tạo người dùng.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['item' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->data($request, $user);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Đã cập nhật người dùng.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể tự xóa tài khoản đang đăng nhập.');
        }
        $user->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return User::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.users.index';
    }


    private function data(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,teacher,student,reviewer'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
        ]);
    }
}
