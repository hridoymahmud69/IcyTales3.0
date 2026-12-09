<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Manual ordering through a `sort_order` column: new records go last, and
 * moveUp()/moveDown() swap a record with its neighbour (admin up/down buttons).
 *
 * Models whose order is scoped (e.g. images of one product) override sortSiblings().
 */
trait HasSortOrder
{
    public static function bootHasSortOrder(): void
    {
        static::creating(function (self $model) {
            if (blank($model->sort_order)) {
                $model->sort_order = (int) $model->sortSiblings()->max('sort_order') + 1;
            }
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy($this->getQualifiedKeyName());
    }

    /**
     * The records this one is ordered among.
     */
    public function sortSiblings(): Builder
    {
        return static::query();
    }

    public function moveUp(): bool
    {
        return $this->moveBy(-1);
    }

    public function moveDown(): bool
    {
        return $this->moveBy(1);
    }

    /**
     * Swap with the neighbour and renumber the siblings 1..n (repairs duplicate values).
     */
    protected function moveBy(int $offset): bool
    {
        $ids = $this->sortSiblings()->ordered()->pluck($this->getKeyName())->all();
        $from = array_search($this->getKey(), $ids, true);
        $to = $from === false ? null : $from + $offset;

        if ($to === null || ! array_key_exists($to, $ids)) {
            return false;
        }

        [$ids[$from], $ids[$to]] = [$ids[$to], $ids[$from]];

        DB::transaction(function () use ($ids) {
            foreach ($ids as $position => $id) {
                static::whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });

        $this->refresh();

        return true;
    }
}
