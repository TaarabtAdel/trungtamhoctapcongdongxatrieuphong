<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffMember extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'position', 'duty', 'phone', 'group_key', 'sort_order'];
}