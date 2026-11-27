<?php

namespace App\Models;

use App\Support\MediaUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'summary',
        'album',
        'type',
        'media_path',
        'external_url',
        'item_date',
        'duration',
    ];

    protected $casts = ['item_date' => 'date'];

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverUrl(): ?string
    {
        $first = $this->relationLoaded('photos')
            ? $this->photos->first()
            : $this->photos()->first();

        if ($first) {
            return $first->mediaUrl();
        }

        return $this->mediaUrl();
    }

    public function mediaUrl(): ?string
    {
        return MediaUpload::url($this->media_path);
    }

    /** URL mở xem / phát (ưu tiên file đã upload, rồi link ngoài). */
    public function playUrl(): ?string
    {
        return $this->mediaUrl() ?: ($this->external_url ?: null);
    }

    public function isVideoFile(): bool
    {
        $path = (string) $this->media_path;

        return (bool) preg_match('/\.(mp4|webm|ogg)(\?|$)/i', $path);
    }

    public function photoCount(): int
    {
        if ($this->relationLoaded('photos')) {
            return $this->photos->count();
        }

        return (int) $this->photos()->count();
    }
}
