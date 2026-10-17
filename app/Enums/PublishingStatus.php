<?php

namespace App\Enums;

enum PublishingStatus: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Approved = 'approved';
    case Cancelled = 'cancelled';

    /**
     * Get the human-readable name of the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::InReview => 'In review',
            self::Approved => 'Approved',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * Determine whether screenings in this status appear on the public website once their announce date has passed.
     */
    public function isPublic(): bool
    {
        return in_array($this, [self::Approved, self::Cancelled], true);
    }
}
