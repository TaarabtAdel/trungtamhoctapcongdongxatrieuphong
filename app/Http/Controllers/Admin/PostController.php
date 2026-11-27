<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use App\Support\AdminList;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $kind = $this->resolveKind($request, true);

        $posts = AdminList::apply(Post::query()->with('postCategory'), $request, ['title', 'summary', 'author', 'slug', 'category'])
            ->where('kind', $kind)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('category_id'), fn ($q) => $q->where('post_category_id', $request->integer('category_id')))
            ->orderByDesc('published_date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'kind' => $kind,
            'categories' => PostCategory::query()->forKind($kind)->ordered()->get(),
            'trashed' => AdminList::trashed($request),
            'trashCount' => Post::onlyTrashed()->where('kind', $kind)->count(),
            'indexRoute' => $this->indexRouteName($kind),
            'createRoute' => $this->createRouteName($kind),
        ]);
    }

    public function create(Request $request): View
    {
        $kind = $this->resolveKind($request, true);

        return view('admin.posts.form', $this->formData(
            new Post(['status' => 'nhap', 'kind' => $kind]),
            $kind
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $kind = $data['kind'];
        $folder = $kind === 'thong-bao' ? 'thong-bao' : 'tin-tuc';
        $data['image'] = MediaUpload::store(
            $request,
            'image_file',
            $folder,
            null,
            $data['slug'] ?? $data['title'] ?? null
        ) ?: ($data['image'] ?? null);
        Post::query()->create($data);

        return redirect()
            ->route($this->indexRouteName($kind))
            ->with('success', $kind === 'thong-bao' ? 'Đã tạo thông báo.' : 'Đã tạo tin bài.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', $this->formData($post, $post->kind));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request, $post);
        $kind = $data['kind'] ?? $post->kind;
        $folder = $kind === 'thong-bao' ? 'thong-bao' : 'tin-tuc';
        $data['image'] = MediaUpload::store(
            $request,
            'image_file',
            $folder,
            $post->image,
            $data['slug'] ?? $data['title'] ?? null
        ) ?: ($data['image'] ?? $post->image);
        $post->update($data);

        return redirect()
            ->route($this->indexRouteName($kind))
            ->with('success', $kind === 'thong-bao' ? 'Đã cập nhật thông báo.' : 'Đã cập nhật tin bài.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return Post::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.news.index';
    }

    public function restore(int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        $post->restore();

        return redirect()
            ->route($this->indexRouteName($post->kind ?: 'tin-tuc'), ['trashed' => 1])
            ->with('success', 'Đã khôi phục khỏi thùng rác.');
    }

    public function forceDestroy(int $id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        $kind = $post->kind ?: 'tin-tuc';
        $post->forceDelete();

        return redirect()
            ->route($this->indexRouteName($kind), ['trashed' => 1])
            ->with('success', 'Đã xóa vĩnh viễn.');
    }

    public function submitReview(Post $post)
    {
        $post->update(['status' => 'cho-duyet']);

        return back()->with('success', 'Đã gửi duyệt.');
    }

    public function approve(Request $request, Post $post)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'reviewer'], true), 403);
        $post->update([
            'status' => 'da-dang',
            'published_date' => $post->published_date ?: now()->toDateString(),
            'reviewed_by' => $request->user()->id,
            'review_note' => $request->input('review_note'),
        ]);

        return back()->with('success', 'Đã duyệt và đăng tin.');
    }

    public function reject(Request $request, Post $post)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'reviewer'], true), 403);
        $data = $request->validate(['review_note' => ['required', 'string']]);
        $post->update([
            'status' => 'tu-choi',
            'reviewed_by' => $request->user()->id,
            'review_note' => $data['review_note'],
        ]);

        return back()->with('success', 'Đã từ chối tin bài.');
    }

    private function formData(Post $post, string $kind): array
    {
        return [
            'post' => $post,
            'kind' => $kind,
            'categories' => PostCategory::query()->forKind($kind)->ordered()->get(),
            'indexRoute' => $this->indexRouteName($kind),
        ];
    }

    private function resolveKind(Request $request, bool $required = false): ?string
    {
        $kind = (string) (
            $request->route()?->parameter('kind')
            ?? $request->route()?->defaults['kind']
            ?? $request->query('kind')
            ?? $request->input('kind')
            ?? ''
        );
        if ($kind === '' && $request->routeIs('admin.notices.*')) {
            $kind = 'thong-bao';
        }
        if ($kind === '' && $request->routeIs('admin.news.*')) {
            $kind = 'tin-tuc';
        }
        if (! in_array($kind, ['tin-tuc', 'thong-bao'], true)) {
            return $required ? 'tin-tuc' : null;
        }

        return $kind;
    }

    private function indexRouteName(string $kind): string
    {
        return $kind === 'thong-bao' ? 'admin.notices.index' : 'admin.news.index';
    }

    private function createRouteName(string $kind): string
    {
        return $kind === 'thong-bao' ? 'admin.notices.create' : 'admin.news.create';
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $kind = $this->resolveKind($request, true);

        $data = $request->validate([
            'kind' => ['nullable', Rule::in(['tin-tuc', 'thong-bao'])],
            'post_category_id' => [
                'nullable',
                'integer',
                Rule::exists('post_categories', 'id')->where(fn ($q) => $q->where('kind', $kind)->whereNull('deleted_at')),
            ],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'published_date' => ['nullable', 'date'],
            'author' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:nhap,cho-duyet,da-dang,tu-choi'],
            'featured' => ['sometimes', 'boolean'],
            'review_note' => ['nullable', 'string'],
        ]);
        unset($data['image_file']);

        $data['kind'] = $kind;
        $data['featured'] = $request->boolean('featured');
        $data['post_category_id'] = $data['post_category_id'] ?? null;

        $category = $data['post_category_id']
            ? PostCategory::query()->find($data['post_category_id'])
            : null;
        $data['category'] = $category?->name;

        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }
        if ($data['status'] === 'da-dang' && empty($data['published_date'])) {
            $data['published_date'] = now()->toDateString();
        }
        $data['summary'] = \App\Support\HtmlSanitizer::clean($data['summary'] ?? '');
        $data['content'] = \App\Support\HtmlSanitizer::clean($data['content'] ?? '');

        return $data;
    }
}
