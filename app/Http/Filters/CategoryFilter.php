<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class CategoryFilter implements Filter
{
    public function __invoke(Builder $query, mixed $value, string $property)
    {
        $ids = is_array($value) ? $value : [$value];

        $query->whereHas('categories', function ($q) use ($ids) {
            $q->whereIn('categories.id', $ids);
        });
    }
}
