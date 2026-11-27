<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeedbackMessage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kind', 'full_name', 'phone', 'email', 'title', 'content', 'status', 'reply',
        'replied_at', 'reply_mailed_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
        'reply_mailed_at' => 'datetime',
    ];
}