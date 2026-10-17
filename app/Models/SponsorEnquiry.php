<?php

namespace App\Models;

use App\Enums\SponsorEnquiryStatus;
use Database\Factories\SponsorEnquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * Someone asking about sponsoring the cinema. Replies happen by email; the status and
 * notes are for the team to keep track.
 */
#[Fillable(['name', 'email', 'organisation', 'phone', 'message', 'status', 'notes', 'closed_at'])]
class SponsorEnquiry extends Model
{
    /** @use HasFactory<SponsorEnquiryFactory> */
    use HasFactory, MassPrunable;

    /**
     * How long closed enquiries are kept before being deleted.
     */
    public const int CLOSED_RETENTION_MONTHS = 12;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SponsorEnquiryStatus::class,
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Delete closed enquiries once they are past the retention period.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::where('status', SponsorEnquiryStatus::Closed)
            ->where('closed_at', '<=', now()->subMonths(self::CLOSED_RETENTION_MONTHS));
    }
}
