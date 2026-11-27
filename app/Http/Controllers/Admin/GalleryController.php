<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesAdminTrash;
use App\Support\AdminList;
use App\Models\GalleryItem;
use App\Models\GalleryPhoto;
use App\Support\MediaUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesAdminTrash;

    public function index(Request $request): View
    {
        $album = trim((string) $request->query('album', ''));
        $type = trim((string) $request->query('type', ''));
        if (! in_array($type, ['image', 'video', ''], true)) {
            $type = '';
        }

        $items = AdminList::apply(GalleryItem::query()->withCount('photos')->with(['photos' => fn ($q) => $q->orderBy('sort_order')->limit(1)]), $request, ['title', 'album', 'type', 'summary'])
            ->when($album !== '', fn ($q) => $q->where('album', $album))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $albums = GalleryItem::query()
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->distinct()
            ->orderBy('album')
            ->pluck('album');

        return view('admin.gallery.index', [
            'items' => $items,
            'albums' => $albums,
            'album' => $album,
            'type' => $type,
            'trashed' => AdminList::trashed($request),
            'trashCount' => GalleryItem::onlyTrashed()->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', [
            'item' => new GalleryItem(['type' => 'image']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);

        $item = DB::transaction(function () use ($request, $data) {
            if (($data['type'] ?? 'image') === 'video') {
                $data['media_path'] = MediaUpload::store(
                    $request,
                    'media',
                    'gallery',
                    null,
                    $data['title'] ?? null
                );
            } else {
                $data['media_path'] = null;
            }

            $item = GalleryItem::query()->create($data);
            $this->syncPhotos($request, $item);

            return $item;
        });

        return redirect()->route('admin.gallery.edit', $item)->with('success', 'Đã thêm album/media.');
    }

    public function edit(GalleryItem $gallery): View
    {
        $gallery->load(['photos' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

        return view('admin.gallery.form', ['item' => $gallery]);
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $this->data($request);

        DB::transaction(function () use ($request, $gallery, $data) {
            if (($data['type'] ?? 'image') === 'video') {
                $data['media_path'] = MediaUpload::store(
                    $request,
                    'media',
                    'gallery',
                    $gallery->media_path,
                    $data['title'] ?? null
                );
            }

            $gallery->update($data);
            $this->syncPhotos($request, $gallery->fresh());
        });

        return redirect()->route('admin.gallery.edit', $gallery)->with('success', 'Đã cập nhật.');
    }

    public function destroy(GalleryItem $gallery)
    {
        $gallery->delete();

        return $this->movedToTrash();
    }

    protected function trashModelClass(): string
    {
        return GalleryItem::class;
    }

    protected function trashIndexRoute(): string
    {
        return 'admin.gallery.index';
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'album' => ['nullable', 'string', 'max:120'],
            'type' => ['required', 'in:image,video'],
            'external_url' => ['nullable', 'string', 'max:500'],
            'item_date' => ['nullable', 'date'],
            'duration' => ['nullable', 'string', 'max:20'],
            'media' => ['nullable', 'file', 'max:51200'],
            'photos' => ['nullable', 'array'],
            'photos.*.caption' => ['nullable', 'string', 'max:500'],
            'photos.*.sort_order' => ['nullable', 'integer', 'min:0'],
            'photos_delete' => ['nullable', 'array'],
            'photos_delete.*' => ['integer'],
            'new_photos' => ['nullable', 'array'],
            'new_photos.*' => ['nullable', 'file', 'max:20480'],
            'new_captions' => ['nullable', 'array'],
            'new_captions.*' => ['nullable', 'string', 'max:500'],
        ]);

        unset(
            $data['media'],
            $data['photos'],
            $data['photos_delete'],
            $data['new_photos'],
            $data['new_captions']
        );

        return $data;
    }

    private function syncPhotos(Request $request, GalleryItem $item): void
    {
        if ($item->type === 'video') {
            return;
        }

        $deleteIds = collect($request->input('photos_delete', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->all();

        if ($deleteIds !== []) {
            $toDelete = $item->photos()->whereIn('id', $deleteIds)->get();
            foreach ($toDelete as $photo) {
                if ($photo->media_path && Storage::disk('public')->exists($photo->media_path)) {
                    Storage::disk('public')->delete($photo->media_path);
                }
                $photo->delete();
            }
        }

        $existing = $request->input('photos', []);
        if (is_array($existing)) {
            foreach ($existing as $photoId => $row) {
                $photo = $item->photos()->whereKey((int) $photoId)->first();
                if (! $photo) {
                    continue;
                }
                $photo->update([
                    'caption' => isset($row['caption']) ? trim((string) $row['caption']) : $photo->caption,
                    'sort_order' => isset($row['sort_order']) ? (int) $row['sort_order'] : $photo->sort_order,
                ]);
            }
        }

        $files = $request->file('new_photos', []);
        $captions = $request->input('new_captions', []);
        if (! is_array($files)) {
            return;
        }

        $sort = (int) ($item->photos()->max('sort_order') ?? -1) + 1;
        foreach ($files as $i => $file) {
            if (! $file) {
                continue;
            }
            $path = MediaUpload::storeFile(
                $file,
                'gallery',
                ($item->title ?: 'anh').'-'.($sort + 1)
            );
            GalleryPhoto::query()->create([
                'gallery_item_id' => $item->id,
                'media_path' => $path,
                'caption' => isset($captions[$i]) ? trim((string) $captions[$i]) : null,
                'sort_order' => $sort,
            ]);
            $sort++;
        }

        // Đồng bộ cover media_path = ảnh đầu
        $cover = $item->photos()->orderBy('sort_order')->orderBy('id')->value('media_path');
        if ($cover && $item->media_path !== $cover) {
            $item->update(['media_path' => $cover]);
        }
    }
}
