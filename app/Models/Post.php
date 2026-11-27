<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kind', 'category', 'post_category_id', 'slug', 'title', 'summary', 'content', 'image',
        'published_date', 'author', 'status', 'featured', 'views', 'attachments', 'review_note', 'reviewed_by',
    ];

    protected $casts = [
        'published_date' => 'date',
        'featured' => 'boolean',
        'attachments' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            Slugger::assign($post, 'title', 'slug', 'tin-bai');
        });
    }

    public function postCategory(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'da-dang');
    }

    public function scopeOfKind($query, string $kind)
    {
        return $query->where('kind', $kind);
    }

    public function isNotice(): bool
    {
        return $this->kind === 'thong-bao';
    }

    public function publicUrl(): string
    {
        if (! $this->slug) {
            return '#';
        }

        return $this->isNotice()
            ? route('notices.show', $this->slug)
            : route('posts.show', $this->slug);
    }

    public function publicIndexUrl(): string
    {
        return $this->isNotice()
            ? route('notices.index')
            : route('posts.index');
    }

    public function categoryLabel(): string
    {
        return $this->postCategory?->name
            ?: ($this->category ?: ($this->isNotice() ? 'Thông báo' : 'Tin tức'));
    }
}
