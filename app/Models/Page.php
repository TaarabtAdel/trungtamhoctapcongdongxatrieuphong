<?php

namespace App\Models;

use App\Support\Slugger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'key',
        'slug',
        'title',
        'path',
        'body_type',
        'content',
        'links',
        'is_system',
        'published',
        'sort_order',
    ];

    protected $casts = [
        'links' => 'array',
        'is_system' => 'boolean',
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Page $page) {
            if ($page->is_system && $page->getOriginal('slug') && $page->isDirty('slug')) {
                $page->slug = $page->getOriginal('slug');
            }
            if ($page->is_system && $page->getOriginal('key') && $page->isDirty('key')) {
                $page->key = $page->getOriginal('key');
            }
            if (! $page->is_system || blank($page->slug)) {
                Slugger::assign($page, 'title', 'slug', 'trang');
            }
            if (blank($page->path) && filled($page->slug)) {
                $page->path = '/trang/'.$page->slug;
            }
            if (blank($page->body_type)) {
                $page->body_type = 'html';
            }
        });
    }

    public static function byKey(string $key): ?self
    {
        return static::query()
            ->where('key', $key)
            ->where('published', true)
            ->first();
    }

    public static function htmlOf(string $key): ?string
    {
        $page = static::byKey($key);

        return $page?->content;
    }

    public function publicUrl(): ?string
    {
        return match ($this->key) {
            'about' => route('about'),
            'lifelong' => route('lifelong'),
            'links' => route('links'),
            'plan_intro' => route('plan'),
            default => $this->slug ? route('pages.show', $this) : ($this->path ?: null),
        };
    }
}
