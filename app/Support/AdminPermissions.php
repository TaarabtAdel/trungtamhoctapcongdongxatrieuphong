<?php

namespace App\Support;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

final class AdminPermissions
{
    /** @return array<string, string> key => label */
    public static function catalog(): array
    {
        $out = [];
        foreach (config('admin_menu', []) as $group) {
            $groupTitle = (string) ($group['title'] ?? '');
            foreach ($group['children'] ?? [] as $item) {
                $key = $item['route'] ?? null;
                if (! $key) {
                    continue;
                }
                $out[$key] = trim($groupTitle.' · '.($item['title'] ?? $key));
            }
        }

        return $out;
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::catalog());
    }

    /** Vai trò hiện trên ma trận (không gồm teacher/student). */
    public static function matrixRoles(): array
    {
        return array_values(config('tthtcd.staff_roles', ['admin', 'reviewer']));
    }

    public static function roleLabel(string $role): string
    {
        return (string) (config('tthtcd.role_labels.'.$role) ?? $role);
    }

    /** @return array<string, list<string>> role => permission keys */
    public static function matrix(): array
    {
        $roles = self::matrixRoles();
        $all = self::keys();
        $granted = RolePermission::query()
            ->whereIn('role', $roles)
            ->get()
            ->groupBy('role')
            ->map(fn ($rows) => $rows->pluck('permission_key')->all())
            ->all();

        $out = [];
        foreach ($roles as $role) {
            if ($role === 'admin') {
                $out[$role] = $all;
                continue;
            }
            $out[$role] = array_values($granted[$role] ?? []);
        }

        return $out;
    }

    public static function can(?User $user, string $permissionKey): bool
    {
        if (! $user) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }
        if (! in_array($user->role, self::matrixRoles(), true)) {
            return false;
        }

        $keys = Cache::remember('admin_perms.'.$user->role, 60, function () use ($user) {
            return RolePermission::query()
                ->where('role', $user->role)
                ->pluck('permission_key')
                ->all();
        });

        return in_array($permissionKey, $keys, true);
    }

    public static function canAccessRoute(?User $user, ?string $routeName): bool
    {
        if (! $user || ! $routeName) {
            return false;
        }
        if ($user->role === 'admin') {
            return true;
        }

        // Luôn cho vào bảng điều khiển nếu đã là staff
        if ($routeName === 'admin.dashboard') {
            return in_array($user->role, self::matrixRoles(), true);
        }

        // Map route cụ thể → permission key (menu route)
        $key = self::permissionKeyForRoute($routeName);
        if ($key === null) {
            // Route admin không gắn menu (restore/force…): cho phép nếu đã vào được quan-tri
            return in_array($user->role, self::matrixRoles(), true);
        }

        return self::can($user, $key);
    }

    public static function permissionKeyForRoute(string $routeName): ?string
    {
        $catalog = self::keys();
        if (in_array($routeName, $catalog, true)) {
            return $routeName;
        }

        // Tin tức / Thông báo dùng chung resource posts.*
        if (str_starts_with($routeName, 'admin.posts.')) {
            $post = request()->route('post');
            $kind = is_object($post) ? ($post->kind ?? null) : null;
            if (! in_array($kind, ['tin-tuc', 'thong-bao'], true)) {
                $kind = request()->input('kind') ?: request()->query('kind');
            }
            if (! in_array($kind, ['tin-tuc', 'thong-bao'], true)) {
                if (request()->routeIs('admin.notices.*')) {
                    $kind = 'thong-bao';
                } else {
                    $kind = 'tin-tuc';
                }
            }

            return $kind === 'thong-bao' ? 'admin.notices.index' : 'admin.news.index';
        }

        // admin.news.edit → admin.news.index
        foreach ($catalog as $key) {
            // admin.posts.index → prefix admin.posts.
            $prefix = preg_replace('/\.(index|edit|create)$/', '', $key);
            if ($prefix && str_starts_with($routeName, $prefix.'.')) {
                return $key;
            }
            // active patterns like admin.posts.*
            if (str_starts_with($routeName, rtrim($prefix, '.').'.')) {
                return $key;
            }
        }

        // backups / settings aliases
        if (str_starts_with($routeName, 'admin.backups.')) {
            return 'admin.backups.index';
        }
        if (str_starts_with($routeName, 'admin.settings.')) {
            return 'admin.settings.edit';
        }
        if ($routeName === 'admin.dashboard') {
            return 'admin.dashboard';
        }

        return null;
    }

    public static function forgetCache(?string $role = null): void
    {
        if ($role) {
            Cache::forget('admin_perms.'.$role);

            return;
        }
        foreach (self::matrixRoles() as $r) {
            Cache::forget('admin_perms.'.$r);
        }
    }
}
