<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryPublicController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = trim((string) $request->query('danh-muc', ''));
        $q = trim((string) $request->query('q', ''));

        $categories = LibraryCategory::query()
            ->published()
            ->ordered()
            ->withCount(['items' => fn ($query) => $query])
            ->get();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $items = LibraryItem::query()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->where('library_category_id', $activeCategory->id))
            ->when($q !== '', fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            }))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('public.library.index', compact('items', 'categories', 'activeCategory', 'q'));
    }

    public function show(LibraryItem $libraryItem): View
    {
        $libraryItem->increment('views');
        $libraryItem->refresh()->loadMissing(['course', 'category']);

        $related = LibraryItem::query()
            ->where('id', '!=', $libraryItem->id)
            ->when(
                $libraryItem->library_category_id,
                fn ($q) => $q->where('library_category_id', $libraryItem->library_category_id),
                fn ($q) => $q->when($libraryItem->group_slug, fn ($qq) => $qq->where('group_slug', $libraryItem->group_slug))
            )
            ->orderByDesc('views')
            ->limit(6)
            ->get();

        return view('public.library.show', [
            'item' => $libraryItem,
            'related' => $related,
        ]);
    }
}
