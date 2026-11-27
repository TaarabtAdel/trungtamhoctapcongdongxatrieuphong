<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RolePermission;
use App\Support\AdminPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function edit(): View
    {
        return view('admin.permissions.edit', [
            'catalog' => AdminPermissions::catalog(),
            'roles' => AdminPermissions::matrixRoles(),
            'matrix' => AdminPermissions::matrix(),
        ]);
    }

    public function update(Request $request)
    {
        $catalog = AdminPermissions::keys();
        $roles = array_values(array_filter(
            AdminPermissions::matrixRoles(),
            fn ($r) => $r !== 'admin'
        ));

        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['nullable', 'array'],
            'permissions.*.*' => ['nullable', 'string'],
        ]);

        $incoming = $data['permissions'] ?? [];

        DB::transaction(function () use ($roles, $catalog, $incoming) {
            foreach ($roles as $role) {
                $selected = array_values(array_intersect(
                    array_map('strval', $incoming[$role] ?? []),
                    $catalog
                ));

                RolePermission::query()->where('role', $role)->delete();
                $now = now();
                $rows = array_map(fn ($key) => [
                    'role' => $role,
                    'permission_key' => $key,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $selected);
                if ($rows !== []) {
                    RolePermission::query()->insert($rows);
                }
            }
        });

        AdminPermissions::forgetCache();

        return redirect()
            ->route('admin.permissions.edit')
            ->with('success', 'Đã lưu ma trận phân quyền.');
    }
}
