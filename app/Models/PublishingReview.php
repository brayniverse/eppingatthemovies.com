<?php

namespace App\Models;

use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use Database\Factories\PublishingReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * A record of a screening or post moving between publishing statuses.
 */
#[Fillable(['user_id', 'transition', 'from_status', 'to_status', 'comment'])]
class PublishingReview extends Model
{
    /** @use HasFactory<PublishingReviewFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transition' => PublishingTransition::class,
            'from_status' => PublishingStatus::class,
            'to_status' => PublishingStatus::class,
        ];
    }

    /**
     * Get the screening or post that changed status.
     *
     * @return MorphTo<Model, $this>
     */
    public function reviewable(): MorphTo
    {
        return $this->morphTo();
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
