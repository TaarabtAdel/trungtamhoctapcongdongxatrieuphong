<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class Slugger
{
    public static function make(?string $source, string $fallback = 'muc'): string
    {
        $source = trim((string) $source);
        $slug = Str::slug(Str::limit($source, 80, ''), '-', 'vi');
        if ($slug === '') {
            $slug = Str::slug($source);
        }

        return $slug !== '' ? $slug : $fallback;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(
        ?string $source,
        string $modelClass,
        ?int $ignoreId = null,
        string $column = 'slug',
        string $fallback = 'muc',
    ): string {
        $base = self::make($source, $fallback);
        $slug = $base;
        $i = 2;

        while (self::exists($modelClass, $column, $slug, $ignoreId)) {
            $slug = $base.'-'.$i;
            $i++;
            if ($i > 500) {
                $slug = $base.'-'.Str::lower(Str::random(4));
                break;
            }
        }

        return $slug;
    }

    /**
     * Gán slug tự sinh nếu đang trống (hoặc $force = true).
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function assign(Model $model, string $sourceAttribute = 'title', string $slugAttribute = 'slug', string $fallback = 'muc', bool $force = false): void
    {
        $current = $model->getAttribute($slugAttribute);
        if (! $force && filled($current)) {
            return;
        }

        $source = (string) $model->getAttribute($sourceAttribute);
        $model->setAttribute(
            $slugAttribute,
            self::unique($source, $model::class, $model->exists ? (int) $model->getKey() : null, $slugAttribute, $fallback)
        );
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private static function exists(string $modelClass, string $column, string $slug, ?int $ignoreId): bool
    {
        $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive($modelClass), true);
        $query = $usesSoftDeletes ? $modelClass::withTrashed() : $modelClass::query();

        return $query
            ->where($column, $slug)
            ->when($ignoreId, fn ($q) => $q->where($q->getModel()->getKeyName(), '!=', $ignoreId))
            ->exists();
    }
}
