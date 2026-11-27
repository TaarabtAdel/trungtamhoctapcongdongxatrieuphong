<?php

namespace App\Support;

use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Thanh công cụ quản trị trên site công khai (kiểu WordPress admin bar).
 */
final class AdminFrontBar
{
    public static function shouldShow(?User $user = null): bool
    {
        $user ??= auth()->user();

        return $user !== null && in_array($user->role, ['admin', 'reviewer'], true);
    }

    /**
     * @return array{user:User,dashboard_url:string,edit_url:?string,edit_label:string,list_url:?string,list_label:?string}|null
     */
    public static function resolve(?User $user = null): ?array
    {
        $user ??= auth()->user();
        if (! self::shouldShow($user)) {
            return null;
        }

        $route = request()->route();
        $name = $route?->getName();
        $params = $route?->parameters() ?? [];

        [$editUrl, $editLabel, $listUrl, $listLabel] = self::mapRoute($name, $params);

        return [
            'user' => $user,
            'dashboard_url' => route('admin.dashboard'),
            'edit_url' => $editUrl,
            'edit_label' => $editLabel,
            'list_url' => $listUrl,
            'list_label' => $listLabel,
        ];
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{0:?string,1:string,2:?string,3:?string}
     */
    private static function mapRoute(?string $name, array $params): array
    {
        $edit = null;
        $editLabel = 'Chỉnh sửa';
        $list = null;
        $listLabel = 'Danh sách';

        try {
            switch ($name) {
                case 'home':
                    $edit = route('admin.settings.edit');
                    $editLabel = 'Cấu hình website';
                    break;

                case 'about':
                    [$edit, $list] = self::pageByKey('about');
                    $editLabel = 'Sửa trang Giới thiệu';
                    $listLabel = 'Trang CMS';
                    break;

                case 'lifelong':
                    [$edit, $list] = self::pageByKey('lifelong');
                    $editLabel = 'Sửa trang Học tập suốt đời';
                    $listLabel = 'Trang CMS';
                    break;

                case 'links':
                    [$edit, $list] = self::pageByKey('links');
                    $editLabel = 'Sửa trang Liên kết';
                    $listLabel = 'Trang CMS';
                    break;

                case 'plan':
                    $edit = route('admin.plans.index');
                    $editLabel = 'Quản lý kế hoạch';
                    $page = Page::byKey('plan_intro');
                    if ($page) {
                        $list = route('admin.pages.edit', $page);
                        $listLabel = 'Sửa phần giới thiệu';
                    }
                    break;

                case 'plan.show':
                    $edit = isset($params['plan']) ? route('admin.plans.edit', $params['plan']) : route('admin.plans.index');
                    $list = route('admin.plans.index');
                    break;

                case 'staff.public':
                    $edit = route('admin.staff.index');
                    $editLabel = 'Quản lý nhân sự';
                    break;

                case 'contact':
                    $edit = route('admin.settings.edit');
                    $editLabel = 'Cấu hình liên hệ';
                    break;

                case 'courses.index':
                    $edit = route('admin.courses.index');
                    $editLabel = 'Quản lý khóa học';
                    $list = route('admin.courses.create');
                    $listLabel = 'Thêm khóa học';
                    break;

                case 'courses.show':
                    $edit = isset($params['course']) ? route('admin.courses.edit', $params['course']) : null;
                    $list = route('admin.courses.index');
                    break;

                case 'posts.index':
                    $edit = route('admin.news.index');
                    $editLabel = 'Quản lý tin tức';
                    $list = route('admin.news.create');
                    $listLabel = 'Thêm tin';
                    break;

                case 'posts.show':
                    $edit = isset($params['slug'])
                        ? self::postEditUrl((string) $params['slug'], 'tin-tuc')
                        : route('admin.news.index');
                    $list = route('admin.news.index');
                    break;

                case 'notices.index':
                    $edit = route('admin.notices.index');
                    $editLabel = 'Quản lý thông báo';
                    $list = route('admin.notices.create');
                    $listLabel = 'Thêm thông báo';
                    break;

                case 'notices.show':
                    $edit = isset($params['slug'])
                        ? self::postEditUrl((string) $params['slug'], 'thong-bao')
                        : route('admin.notices.index');
                    $list = route('admin.notices.index');
                    break;

                case 'documents.public':
                    $edit = route('admin.documents.index');
                    $editLabel = 'Quản lý văn bản';
                    $list = route('admin.documents.create');
                    $listLabel = 'Thêm văn bản';
                    break;

                case 'documents.show':
                    $edit = isset($params['document']) ? route('admin.documents.edit', $params['document']) : null;
                    $list = route('admin.documents.index');
                    break;

                case 'library.public':
                    $edit = route('admin.library.index');
                    $editLabel = 'Quản lý thư viện';
                    $list = route('admin.library.create');
                    $listLabel = 'Thêm mục';
                    break;

                case 'library.show':
                    $edit = isset($params['libraryItem']) ? route('admin.library.edit', $params['libraryItem']) : null;
                    $list = route('admin.library.index');
                    break;

                case 'gallery.public':
                    $edit = route('admin.gallery.index');
                    $editLabel = 'Quản lý gallery';
                    $list = route('admin.gallery.create');
                    $listLabel = 'Thêm mục';
                    break;

                case 'exemplary.public':
                    $edit = route('admin.exemplary.index');
                    $editLabel = 'Quản lý gương học tập';
                    $list = route('admin.exemplary.create');
                    $listLabel = 'Thêm gương';
                    break;

                case 'exemplary.show':
                    $edit = isset($params['exemplary']) ? route('admin.exemplary.edit', $params['exemplary']) : null;
                    $list = route('admin.exemplary.index');
                    break;

                case 'heritage.index':
                    $edit = route('admin.heritage.index');
                    $editLabel = 'Quản lý di tích';
                    $list = route('admin.heritage.create');
                    $listLabel = 'Thêm di tích';
                    break;

                case 'heritage.show':
                    $edit = isset($params['heritageSite']) ? route('admin.heritage.edit', $params['heritageSite']) : null;
                    $list = route('admin.heritage.index');
                    break;

                case 'events.index':
                    $edit = route('admin.events.index');
                    $editLabel = 'Quản lý lịch';
                    $list = route('admin.events.create');
                    $listLabel = 'Thêm sự kiện';
                    break;

                case 'pages.show':
                    $edit = isset($params['page']) ? route('admin.pages.edit', $params['page']) : route('admin.pages.index');
                    $list = route('admin.pages.index');
                    break;

                case 'register.form':
                    $edit = route('admin.registrations.index');
                    $editLabel = 'Hộp thư đăng ký';
                    break;

                case 'survey.form':
                    $edit = route('admin.surveys.index');
                    $editLabel = 'Hộp thư khảo sát';
                    break;

                case 'feedback.form':
                    $edit = route('admin.feedback.index');
                    $editLabel = 'Hộp thư góp ý';
                    break;

                default:
                    if ($name && Route::has('admin.dashboard')) {
                        $edit = null;
                    }
                    break;
            }
        } catch (\Throwable) {
            $edit = null;
            $list = null;
        }

        return [$edit, $editLabel, $list, $listLabel];
    }

    /** @return array{0:?string,1:?string} */
    private static function pageByKey(string $key): array
    {
        $page = Page::byKey($key);
        if (! $page) {
            return [route('admin.pages.index'), route('admin.pages.index')];
        }

        return [route('admin.pages.edit', $page), route('admin.pages.index')];
    }

    private static function postEditUrl(string $slug, string $kind): string
    {
        $post = \App\Models\Post::query()
            ->where('slug', $slug)
            ->where('kind', $kind)
            ->first();

        return $post
            ? route('admin.posts.edit', $post)
            : ($kind === 'thong-bao' ? route('admin.notices.index') : route('admin.news.index'));
    }
}
