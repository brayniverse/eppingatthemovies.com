<?php

namespace App\Concerns;

use App\Enums\Permission;
use App\Enums\PublishingStatus;
use App\Enums\PublishingTransition;
use App\Models\PublishingReview;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Content that moves through Draft, In review and Approved before appearing publicly.
 *
 * @property PublishingStatus $status
 * @property CarbonInterface|null $visible_after
 */
trait HasPublishingWorkflow
{
    /**
     * Get the permissions that control viewing, editing and publishing this type.
     *
     * @return array{view: Permission, edit: Permission, publish: Permission}
     */
    abstract public static function publishingPermissions(): array;

    /**
     * Get the attributes that must be filled before publishing, mapped to a human-readable description.
     *
     * @return array<string, string>
     */
    abstract public static function publishingRequirements(): array;

    /**
     * Get the name used for this item in emails and messages.
     */
    abstract public function publishingTitle(): string;

    /**
     * Get the admin page for this item.
     */
    abstract public function adminUrl(): string;

    /**
     * Get the transitions this type supports.
     *
     * @return list<PublishingTransition>
     */
    public static function publishingTransitions(): array
    {
        return PublishingTransition::cases();
    }

    public function initializeHasPublishingWorkflow(): void
    {
        $this->mergeCasts([
            'status' => PublishingStatus::class,
            'visible_after' => 'datetime',
        ]);
    }

    /**
     * Get the history of status changes, newest first.
     *
     * @return MorphMany<PublishingReview, $this>
     */
    public function reviews(): MorphMany
    {
        return $this->morphMany(PublishingReview::class, 'reviewable')->latest()->latest('id');
    }

    /**
     * Get the user who most recently submitted the item for review.
     */
    public function submitter(): ?User
    {
        return $this->reviews()->where('transition', PublishingTransition::Submit)->first()?->user;
    }

    /**
     * Determine whether the item has ever been approved.
     */
    public function hasBeenApproved(): bool
    {
        return $this->reviews()->where('to_status', PublishingStatus::Approved)->exists();
    }

    /**
     * Determine whether the item is currently shown publicly.
     */
    public function isPublic(): bool
    {
        return $this->status->isPublic() && ($this->visible_after === null || $this->visible_after->isPast());
    }

    /**
     * Get the human-readable names of required details the item is missing.
     *
     * @return list<string>
     */
    public function missingPublishingDetails(): array
    {
        return collect(static::publishingRequirements())
            ->filter(fn (string $description, string $attribute) => blank($this->{$attribute}))
            ->values()
            ->all();
    }

    /**
     * Limit to items shown publicly: approved or cancelled, and past their announce date.
     */
    public function scopeVisible(Builder $query): void
    {
        $query
            ->whereIn('status', [PublishingStatus::Approved, PublishingStatus::Cancelled])
            ->where(function (Builder $query) {
                $query->whereNull('visible_after')->orWhere('visible_after', '<=', now());
            });
    }
}
