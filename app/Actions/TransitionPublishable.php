<?php

namespace App\Actions;

use App\Concerns\HasPublishingWorkflow;
use App\Enums\PublishingTransition;
use App\Models\User;
use App\Notifications\PublishableApproved;
use App\Notifications\PublishableRejected;
use App\Notifications\PublishableSubmitted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class TransitionPublishable
{
    /**
     * Move a screening or post to a new status, record it in the history and notify the people involved.
     *
     * @param  Model&HasPublishingWorkflow  $publishable
     *
     * @throws ValidationException
     */
    public function __invoke(Model $publishable, PublishingTransition $transition, User $actor, ?string $comment = null): void
    {
        if ($transition->requiresComment() && blank($comment)) {
            throw ValidationException::withMessages(['comment' => 'Explain why so the submitter knows what to change.']);
        }

        $missingDetails = $transition->requiresCompleteDetails() ? $publishable->missingPublishingDetails() : [];

        if ($missingDetails !== []) {
            throw ValidationException::withMessages([
                'transition' => 'Add '.collect($missingDetails)->join(', ', ' and ').' first.',
            ]);
        }

        $submitter = $publishable->submitter();
        $fromStatus = $publishable->status;

        DB::transaction(function () use ($publishable, $transition, $actor, $comment, $fromStatus) {
            $publishable->forceFill(['status' => $transition->to()])->save();

            $publishable->reviews()->create([
                'user_id' => $actor->id,
                'transition' => $transition,
                'from_status' => $fromStatus,
                'to_status' => $transition->to(),
                'comment' => filled($comment) ? $comment : null,
            ]);
        });

        $this->notify($publishable, $transition, $actor, $submitter, $comment);
    }

    /**
     * Tell other publishers about submissions, and tell the submitter about the decision.
     *
     * @param  Model&HasPublishingWorkflow  $publishable
     */
    private function notify(Model $publishable, PublishingTransition $transition, User $actor, ?User $submitter, ?string $comment): void
    {
        $submitterToNotify = $submitter?->isNot($actor) ? $submitter : null;

        match ($transition) {
            PublishingTransition::Submit => Notification::send(
                User::holdingPermission($publishable::publishingPermissions()['publish'])->whereKeyNot($actor->id)->get(),
                new PublishableSubmitted($publishable, $actor),
            ),
            PublishingTransition::Approve => $submitterToNotify?->notify(new PublishableApproved($publishable, $actor)),
            PublishingTransition::Reject => $submitterToNotify?->notify(new PublishableRejected($publishable, $actor, $comment)),
            default => null,
        };
    }
}
