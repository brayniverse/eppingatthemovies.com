<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A copy of an Eventbrite order for a screening. Bookings belong to the buyer's email
 * address rather than a user, so tickets bought before signing up still show up.
 */
#[Fillable(['screening_id', 'eventbrite_order_id', 'email', 'name', 'status', 'ticket_quantity', 'tickets', 'placed_at'])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'ticket_quantity' => 'integer',
            'tickets' => 'array',
            'placed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Screening, $this>
     */
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class)->withTrashed();
    }
}
