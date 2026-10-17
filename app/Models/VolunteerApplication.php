<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Database\Factories\VolunteerApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Someone offering to take on a volunteer role. The name and phone are kept as the
 * applicant typed them, so a guest applying with an existing email cannot change
 * that user's details.
 */
#[Fillable(['volunteer_role_id', 'user_id', 'name', 'phone', 'message'])]
class VolunteerApplication extends Model
{
    /** @use HasFactory<VolunteerApplicationFactory> */
    use HasFactory, MassPrunable;

    /**
     * How long declined applications are kept before being deleted.
     */
    public const int DECLINED_RETENTION_MONTHS = 6;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'decided_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<VolunteerRole, $this>
     */
    public function volunteerRole(): BelongsTo
    {
        return $this->belongsTo(VolunteerRole::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reviewer who approved or declined the application.
     *
     * @return BelongsTo<User, $this>
     */
    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    /**
     * Delete declined applications once they are past the retention period.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::where('status', ApplicationStatus::Declined)
            ->where('decided_at', '<=', now()->subMonths(self::DECLINED_RETENTION_MONTHS));
    }
}
