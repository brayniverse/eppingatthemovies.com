<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Models shown in a hand-picked order, held in a `position` column.
 */
trait HasPosition
{
    public static function bootHasPosition(): void
    {
        static::creating(function (self $model) {
            $model->position ??= (static::max('position') ?? 0) + 1;
        });
    }

    /**
     * Order by position.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * Swap places with the neighbouring item above (-1) or below (+1).
     */
    public function move(int $direction): void
    {
        $neighbour = static::query()
            ->where('position', $direction < 0 ? '<' : '>', $this->position)
            ->orderBy('position', $direction < 0 ? 'desc' : 'asc')
            ->first();

        if ($neighbour === null) {
            return;
        }

        DB::transaction(function () use ($neighbour) {
            [$this->position, $neighbour->position] = [$neighbour->position, $this->position];

            $this->save();
            $neighbour->save();
        });
    }
}
