<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficialDocument extends Model
{
    use SoftDeletes;

    protected $table = 'documents';

    protected $fillable = [
        'code', 'slug', 'title', 'doc_type', 'level', 'issuer', 'summary',
        'issue_date', 'file_path', 'file_size', 'external_url', 'views',
    ];

    protected $casts = ['issue_date' => 'date'];

    protected static function booted(): void
    {
        static::saving(function (OfficialDocument $doc) {
            Slugger::assign($doc, 'title', 'slug', 'van-ban');
        });
    }
}