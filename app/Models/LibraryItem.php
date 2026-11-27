<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'type', 'library_category_id', 'group_slug', 'course_id', 'format', 'author',
        'views', 'description', 'external_url', 'file_path', 'file_size', 'cover_image', 'external_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (LibraryItem $item) {
            Slugger::assign($item, 'title', 'slug', 'hoc-lieu');
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LibraryCategory::class, 'library_category_id');
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }
        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        return asset('storage/'.$this->cover_image);
    }
}