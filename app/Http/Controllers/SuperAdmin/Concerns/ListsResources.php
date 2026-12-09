<?php

namespace App\Http\Controllers\SuperAdmin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Search / sort / per-page handling shared by admin index screens
 * (the query string useSearchAndSort.js sends).
 */
trait ListsResources
{
    /**
     * @param  list<string>  $sortable  columns the table may be sorted by
     * @return array{search: string, sort_by: ?string, sort_type: string, per_page: int}
     */
    protected function listFilters(Request $request, array $sortable): array
    {
        $sortBy = $request->query('sort_by');
        $perPage = (int) $request->query('per_page', 10);

        return [
            'search' => trim((string) $request->query('search', '')),
            'sort_by' => in_array($sortBy, $sortable, true) ? $sortBy : null,
            'sort_type' => $request->query('sort_type') === 'desc' ? 'desc' : 'asc',
            'per_page' => in_array($perPage, [10, 20, 30], true) ? $perPage : 10,
        ];
    }

    /**
     * Apply the chosen sort, or $default when none was chosen.
     *
     * @param  array{sort_by: ?string, sort_type: string}  $filters
     */
    protected function applySort(Builder $query, array $filters, callable $default): Builder
    {
        return $filters['sort_by']
            ? $query->orderBy($filters['sort_by'], $filters['sort_type'])->orderBy($query->getModel()->getQualifiedKeyName())
            : $default($query);
    }
}
