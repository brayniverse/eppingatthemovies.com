<?php

namespace App\Actions;

use App\Enums\Permission;
use App\Enums\ScreeningTransition;
use App\Models\Screening;
use App\Models\User;
use App\Notifications\ScreeningApproved;
use App\Notifications\ScreeningRejected;
use App\Notifications\ScreeningSubmitted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class TransitionScreening
{
    /**
     * Move the screening to a new status, record it in the history and notify the people involved.
     *
     * @throws ValidationException
     */
    public function __invoke(Screening $screening, ScreeningTransition $transition, User $actor, ?string $comment = null): void
    {
        if ($transition->requiresComment() && blank($comment)) {
            throw ValidationException::withMessages(['comment' => 'Explain why so the submitter knows what to change.']);
        }

        $missingDetails = $transition->requiresCompleteScreening() ? $screening->missingPublishingDetails() : [];

        if ($missingDetails !== []) {
            throw ValidationException::withMessages([
                'transition' => 'Add '.collect($missingDetails)->join(', ', ' and ').' first.',
            ]);
        }

        $submitter = $screening->submitter();
        $fromStatus = $screening->status;

        DB::transaction(function () use ($screening, $transition, $actor, $comment, $fromStatus) {
            $screening->forceFill(['status' => $transition->to()])->save();

            $screening->reviews()->create([
                'user_id' => $actor->id,
                'transition' => $transition,
                'from_status' => $fromStatus,
                'to_status' => $transition->to(),
                'comment' => filled($comment) ? $comment : null,
            ]);
        });

        $this->notify($screening, $transition, $actor, $submitter, $comment);
    }

    /**
     * Tell other publishers about submissions, and tell the submitter about the decision.
     */
    private function notify(Screening $screening, ScreeningTransition $transition, User $actor, ?User $submitter, ?string $comment): void
    {
        $submitterToNotify = $submitter?->isNot($actor) ? $submitter : null;

        match ($transition) {
            ScreeningTransition::Submit => Notification::send(
                User::holdingPermission(Permission::ProgrammePublish)->whereKeyNot($actor->id)->get(),
                new ScreeningSubmitted($screening, $actor),
            ),
            ScreeningTransition::Approve => $submitterToNotify?->notify(new ScreeningApproved($screening, $actor)),
            ScreeningTransition::Reject => $submitterToNotify?->notify(new ScreeningRejected($screening, $actor, $comment)),
            default => null,
        };
    }
}
