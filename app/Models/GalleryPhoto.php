<?php

namespace App\Models;

use App\Support\MediaUpload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    protected $fillable = ['gallery_item_id', 'media_path', 'caption', 'sort_order'];

    public function item(): BelongsTo
    {
        return $this->belongsTo(GalleryItem::class, 'gallery_item_id');
    }

    public function mediaUrl(): ?string
    {
        return MediaUpload::url($this->media_path);
    }
}
