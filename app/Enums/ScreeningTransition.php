<?php

namespace App\Enums;

enum ScreeningTransition: string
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
     * @return list<ScreeningStatus>
     */
    public function fromStatuses(): array
    {
        return match ($this) {
            self::Submit => [ScreeningStatus::Draft],
            self::Approve => [ScreeningStatus::Draft, ScreeningStatus::InReview],
            self::Reject, self::Withdraw => [ScreeningStatus::InReview],
            self::Unpublish, self::Cancel => [ScreeningStatus::Approved],
            self::Reinstate => [ScreeningStatus::Cancelled],
        };
    }

    /**
     * Get the status the screening moves to.
     */
    public function to(): ScreeningStatus
    {
        return match ($this) {
            self::Submit => ScreeningStatus::InReview,
            self::Approve, self::Reinstate => ScreeningStatus::Approved,
            self::Reject, self::Withdraw, self::Unpublish => ScreeningStatus::Draft,
            self::Cancel => ScreeningStatus::Cancelled,
        };
    }

    /**
     * Get the permissions that allow a user to apply this transition; any one of them is enough.
     *
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Submit => [Permission::ProgrammeEdit],
            self::Withdraw => [Permission::ProgrammeEdit, Permission::ProgrammePublish],
            default => [Permission::ProgrammePublish],
        };
    }

    /**
     * Determine whether the transition can be applied to a screening in the given status.
     */
    public function canApplyTo(ScreeningStatus $status): bool
    {
        return in_array($status, $this->fromStatuses(), true);
    }

    /**
     * Determine whether the screening must have all its required details before this transition.
     */
    public function requiresCompleteScreening(): bool
    {
        return $this->to() !== ScreeningStatus::Draft;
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
