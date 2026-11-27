<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'external_id', 'sort_order', 'published',
    ];

    protected $casts = [
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (LibraryCategory $item) {
            Slugger::assign($item, 'name', 'slug', 'thu-vien');
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(LibraryItem::class);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
