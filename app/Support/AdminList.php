<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminList
{
    /**
     * Áp dụng thùng rác + tìm kiếm LIKE trên các cột.
     *
     * @param  list<string>  $columns
     */
    public static function apply(Builder $query, Request $request, array $columns = []): Builder
    {
        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $term = trim((string) $request->input('q', ''));
        if ($term !== '' && $columns !== []) {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(function (Builder $inner) use ($columns, $like) {
                foreach ($columns as $i => $column) {
                    if (str_contains($column, '.')) {
                        // relation search: teacher.name → whereHas not supported here; keep flat columns
                        continue;
                    }
                    if ($i === 0) {
                        $inner->where($column, 'like', $like);
                    } else {
                        $inner->orWhere($column, 'like', $like);
                    }
                }
            });
        }

        return $query;
    }

    public static function trashed(Request $request): bool
    {
        return $request->boolean('trashed');
    }
}
