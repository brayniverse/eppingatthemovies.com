<?php

namespace App\Models;

use App\Enums\ScreeningStatus;
use App\Enums\ScreeningTransition;
use Database\Factories\ScreeningReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A record of a screening moving between publishing statuses.
 */
#[Fillable(['user_id', 'transition', 'from_status', 'to_status', 'comment'])]
class ScreeningReview extends Model
{
    /** @use HasFactory<ScreeningReviewFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transition' => ScreeningTransition::class,
            'from_status' => ScreeningStatus::class,
            'to_status' => ScreeningStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Screening, $this>
     */
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    /**
     * Get the user who made the change; null once that user has been deleted.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
