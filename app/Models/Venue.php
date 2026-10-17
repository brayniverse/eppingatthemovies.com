<?php

namespace App\Models;

use Database\Factories\VenueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'address', 'capacity', 'notes'])]
class Venue extends Model
{
    /** @use HasFactory<VenueFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::updated(function (Venue $venue) {
            if ($venue->wasChanged(['name', 'address', 'capacity'])) {
                $venue->screenings()
                    ->whereNotNull('eventbrite_event_id')
                    ->where('starts_at', '>', now())
                    ->each(fn (Screening $screening) => $screening->queueEventbriteSync());
            }
        });
    }

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    /**
     * @return HasMany<Screening, $this>
     */
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    /**
     * Determine whether any screening, including deleted ones, has used the venue.
     */
    public function hasBeenUsed(): bool
    {
        return $this->screenings()->withTrashed()->exists();
    }
}
