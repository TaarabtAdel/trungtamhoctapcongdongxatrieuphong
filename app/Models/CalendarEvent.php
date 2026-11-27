<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalendarEvent extends Model
{
    use SoftDeletes;

    protected $fillable = ['event_date', 'start_time', 'end_time', 'title', 'kind', 'location', 'audience', 'host'];

    protected $casts = ['event_date' => 'date'];
}