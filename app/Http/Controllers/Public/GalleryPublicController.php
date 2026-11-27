<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryPublicController extends Controller
{
    public function index(Request $request): View
    {
        $album = trim((string) $request->query('album', ''));
        $type = trim((string) $request->query('loai', ''));
        if (! in_array($type, ['image', 'video', ''], true)) {
            $type = '';
        }

        $albums = GalleryItem::query()
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->distinct()
            ->orderBy('album')
            ->pluck('album');

        $items = GalleryItem::query()
            ->with(['photos' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->when($album !== '', fn ($q) => $q->where('album', $album))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->orderByDesc('item_date')
            ->orderByDesc('id')
            ->paginate(24)
            ->withQueryString();

        return view('public.gallery.index', compact('items', 'albums', 'album', 'type'));
    }
}
