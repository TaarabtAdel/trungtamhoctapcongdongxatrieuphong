<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostPublicController extends Controller
{
    public function index(): View
    {
        return $this->list('tin-tuc', 'posts.index', 'Tin tức – hoạt động', 'Tin bài mới nhất từ Trung tâm Học tập cộng đồng.');
    }

    public function notices(): View
    {
        return $this->list('thong-bao', 'notices.index', 'Thông báo', 'Thông báo tuyển sinh, lịch hoạt động và thông tin từ Trung tâm.');
    }

    public function show(string $slug): View|RedirectResponse
    {
        return $this->detail($slug, 'tin-tuc');
    }

    public function showNotice(string $slug): View|RedirectResponse
    {
        return $this->detail($slug, 'thong-bao');
    }

    private function list(string $kind, string $routeName, string $title, string $description): View
    {
        $categorySlug = request('danh-muc');
        $categories = PostCategory::query()
            ->forKind($kind)
            ->published()
            ->ordered()
            ->get();

        $activeCategory = $categorySlug
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $posts = Post::published()
            ->ofKind($kind)
            ->with('postCategory')
            ->when($activeCategory, fn ($q) => $q->where('post_category_id', $activeCategory->id))
            ->orderByDesc('published_date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('public.posts.index', [
            'posts' => $posts,
            'kind' => $kind,
            'title' => $title,
            'description' => $description,
            'routeName' => $routeName,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    private function detail(string $slug, string $expectedKind): View|RedirectResponse
    {
        $post = Post::published()->with('postCategory')->where('slug', $slug)->firstOrFail();

        if ($post->kind !== $expectedKind) {
            return redirect()->to($post->publicUrl(), 301);
        }

        $post->increment('views');
        $post->refresh();

        return view('public.posts.show', compact('post'));
    }
}
