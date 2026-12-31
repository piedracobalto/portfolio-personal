<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class ContentSearch
{
    public const MAX_TERM = 100;

    public static function normalize(?string $term): string
    {
        $term = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string) $term) ?? '';

        return mb_substr(trim($term), 0, self::MAX_TERM);
    }

    /**
     * @param  Builder<Model>  $query
     * @param  list<string>  $extraColumns
     * @return Builder<Model>
     */
    public static function apply(Builder $query, string $term, array $extraColumns = []): Builder
    {
        $term = self::normalize($term);

        if ($term === '') {
            return $query;
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
        $pattern = '%'.$escaped.'%';
        $columns = array_values(array_unique(array_merge(
            ['title', 'title_en', 'summary', 'summary_en', 'body', 'body_en', 'slug'],
            $extraColumns,
        )));

        return $query->where(function (Builder $query) use ($columns, $pattern): void {
            foreach ($columns as $column) {
                $query->orWhere($column, 'ilike', $pattern);
            }
        });
    }
}
