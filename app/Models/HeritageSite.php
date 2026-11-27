<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class HeritageSite extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'name', 'location', 'rank', 'kind', 'decision',
        'cover_image', 'managed_by', 'sort_order',
        'summary', 'note', 'article', 'visit_tips', 'views',
    ];

    public function coverUrl(): string
    {
        if ($this->cover_image) {
            if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
                return $this->cover_image;
            }

            return asset('storage/'.$this->cover_image);
        }

        return asset('storage/placeholders/heritage-1200x800.jpg');
    }

    protected $casts = [
        'article' => 'array',
        'visit_tips' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (HeritageSite $site) {
            if (blank($site->code)) {
                $site->code = 'dt-'.Str::lower(Str::random(8));
            }
        });
    }
}