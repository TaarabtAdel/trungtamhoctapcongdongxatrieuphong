<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyPlan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'slug', 'title', 'year', 'doc_type', 'issuer', 'signer_name', 'signer_title',
        'issue_date', 'place', 'summary', 'content', 'file_path', 'file_size',
        'published', 'sort_order',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'published' => 'boolean',
        'year' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (StudyPlan $plan) {
            Slugger::assign($plan, 'title', 'slug', 'ke-hoach');
            if (blank($plan->year) && $plan->issue_date) {
                $plan->year = (int) $plan->issue_date->format('Y');
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }
}
