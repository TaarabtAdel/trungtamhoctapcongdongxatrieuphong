<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramGroup extends Model
{
    protected $fillable = ['slug', 'title', 'short_title', 'icon', 'color', 'description', 'sort_order'];
}