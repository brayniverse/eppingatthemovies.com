<?php

namespace App\Enums;

enum PublishingTransition: string
{
    case Submit = 'submit';
    case Approve = 'approve';
    case Reject = 'reject';
    case Withdraw = 'withdraw';
    case Unpublish = 'unpublish';
    case Cancel = 'cancel';
    case Reinstate = 'reinstate';

    /**
     * Get the statuses this transition can be applied from.
     *
     * @return list<PublishingStatus>
     */
    public function fromStatuses(): array
    {
        return match ($this) {
            self::Submit => [PublishingStatus::Draft],
            self::Approve => [PublishingStatus::Draft, PublishingStatus::InReview],
            self::Reject, self::Withdraw => [PublishingStatus::InReview],
            self::Unpublish, self::Cancel => [PublishingStatus::Approved],
            self::Reinstate => [PublishingStatus::Cancelled],
        };
    }

    /**
     * Get the status the screening moves to.
     */
    public function to(): PublishingStatus
    {
        return match ($this) {
            self::Submit => PublishingStatus::InReview,
            self::Approve, self::Reinstate => PublishingStatus::Approved,
            self::Reject, self::Withdraw, self::Unpublish => PublishingStatus::Draft,
            self::Cancel => PublishingStatus::Cancelled,
        };
    }

    /**
     * Get the permissions that allow a user to apply this transition; any one of them is enough.
     *
     * @param  array{view: Permission, edit: Permission, publish: Permission}  $permissions  the publishable type's permissions
     * @return list<Permission>
     */
    public function permissions(array $permissions): array
    {
        return match ($this) {
            self::Submit => [$permissions['edit']],
            self::Withdraw => [$permissions['edit'], $permissions['publish']],
            default => [$permissions['publish']],
        };
    }

    /**
     * Determine whether the transition can be applied to a screening in the given status.
     */
    public function canApplyTo(PublishingStatus $status): bool
    {
        return in_array($status, $this->fromStatuses(), true);
    }

    /**
     * Determine whether the item must have all its required details before this transition.
     */
    public function requiresCompleteDetails(): bool
    {
        return $this->to() !== PublishingStatus::Draft;
    }

    /**
     * Determine whether a comment explaining the transition is required.
     */
    public function requiresComment(): bool
    {
        return $this === self::Reject;
    }

    /**
     * Get the label for the button that applies the transition.
     */
    public function label(): string
    {
        return match ($this) {
            self::Submit => 'Submit for review',
            self::Approve => 'Approve',
            self::Reject => 'Reject',
            self::Withdraw => 'Withdraw from review',
            self::Unpublish => 'Unpublish',
            self::Cancel => 'Cancel screening',
            self::Reinstate => 'Reinstate',
        };
    }

    /**
     * Get the past-tense description used in the screening's history.
     */
    public function pastTense(): string
    {
        return match ($this) {
            self::Submit => 'submitted for review',
            self::Approve => 'approved',
            self::Reject => 'rejected',
            self::Withdraw => 'withdrew from review',
            self::Unpublish => 'unpublished',
            self::Cancel => 'cancelled',
            self::Reinstate => 'reinstated',
        };
    }
}
