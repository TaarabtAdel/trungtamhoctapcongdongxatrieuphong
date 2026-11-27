<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'email', 'gender', 'birth_year', 'village', 'phone', 'occupation', 'joined_at'];

    protected $casts = [
        'joined_at' => 'date',
        'birth_year' => 'integer',
    ];
}
