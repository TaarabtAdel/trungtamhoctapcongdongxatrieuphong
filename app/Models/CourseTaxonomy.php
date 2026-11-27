<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseTaxonomy extends Model
{
    use SoftDeletes;

    public const KIND_SUBJECT = 'linh-vuc';

    public const KIND_LEVEL = 'trinh-do';

    protected $fillable = [
        'kind', 'name', 'slug', 'sort_order', 'published',
    ];

    protected $casts = [
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (CourseTaxonomy $item) {
            Slugger::assign($item, 'name', 'slug', $item->kind === self::KIND_LEVEL ? 'trinh-do' : 'linh-vuc');
        });
    }

    public function scopeOfKind($query, string $kind)
    {
        return $query->where('kind', $kind);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function kindLabels(): array
    {
        return [
            self::KIND_SUBJECT => 'Lĩnh vực',
            self::KIND_LEVEL => 'Trình độ',
        ];
    }
}
