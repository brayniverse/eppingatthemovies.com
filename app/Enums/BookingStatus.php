<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Confirmed = 'confirmed';
    case Refunded = 'refunded';
    case Cancelled = 'cancelled';

    /**
     * Work out the status of a booking from its Eventbrite order status and the tickets still valid on it.
     */
    public static function forEventbriteOrder(string $orderStatus, int $validTickets): self
    {
        return match (true) {
            $orderStatus === 'refunded' => self::Refunded,
            $orderStatus !== 'placed', $validTickets === 0 => self::Cancelled,
            default => self::Confirmed,
        };
    }

    /**
     * Get the human-readable name of the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Confirmed => 'Confirmed',
            self::Refunded => 'Refunded',
            self::Cancelled => 'Cancelled',
        };
    }
}
