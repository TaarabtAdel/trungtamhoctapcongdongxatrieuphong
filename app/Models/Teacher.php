<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'email', 'title', 'unit', 'phone', 'specialties'];

    protected $casts = [
        'specialties' => 'array',
    ];
}
