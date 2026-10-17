<?php

namespace App\Enums;

enum TicketAvailability: string
{
    case SoldOut = 'sold_out';
    case FewLeft = 'few_left';

    /**
     * The share of capacity at or below which tickets are shown as running out.
     */
    public const float FEW_LEFT_SHARE = 0.15;

    /**
     * Work out how to describe the tickets left, or null when there are plenty.
     */
    public static function forTickets(int $remaining, int $capacity): ?self
    {
        return match (true) {
            $remaining <= 0 => self::SoldOut,
            $remaining <= $capacity * self::FEW_LEFT_SHARE => self::FewLeft,
            default => null,
        };
    }

    /**
     * Get the human-readable description of the availability.
     */
    public function label(): string
    {
        return match ($this) {
            self::SoldOut => 'Sold out',
            self::FewLeft => 'Last few tickets',
        };
    }
}
