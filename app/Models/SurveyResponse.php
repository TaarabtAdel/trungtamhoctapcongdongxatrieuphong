<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveyResponse extends Model
{
    use SoftDeletes;

    protected $fillable = ['age_group', 'topics', 'time_slots', 'mode', 'suggestion'];

    protected $casts = [
        'topics' => 'array',
        'time_slots' => 'array',
    ];
}