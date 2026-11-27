<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExemplaryPerson extends Model
{
    use SoftDeletes;

    protected $table = 'exemplary_people';

    protected $fillable = [
        'name', 'slug', 'category', 'village', 'headline', 'story', 'achievements', 'avatar', 'views',
    ];

    protected $casts = ['achievements' => 'array'];

    protected static function booted(): void
    {
        static::saving(function (ExemplaryPerson $item) {
            Slugger::assign($item, 'name', 'slug', 'guong-hoc-tap');
        });
    }
}
