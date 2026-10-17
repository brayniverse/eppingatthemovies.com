<?php

namespace App\Concerns;

use App\Enums\PublishingTransition;
use App\Models\PublishingReview;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * Formats publishing history and available transitions for admin pages.
 */
trait PresentsPublishingWorkflow
{
    /**
     * @param  Model&HasPublishingWorkflow  $publishable
     * @return list<array{id: int, user: string, description: string, comment: string|null, created_at: string|null}>
     */
    protected function publishingHistory(Model $publishable): array
    {
        return $publishable->reviews()->with('user:id,name')->get()
            ->map(fn (PublishingReview $review) => [
                'id' => $review->id,
                'user' => $review->user?->name ?? 'Deleted user',
                'description' => $review->transition->pastTense(),
                'comment' => $review->comment,
                'created_at' => $this->displayTime($review->created_at, 'j M Y, H:i'),
            ])
            ->all();
    }

    /**
     * Get the transitions the user can apply right now.
     *
     * @param  Model&HasPublishingWorkflow  $publishable
     * @return list<array{value: string, label: string, requires_comment: bool}>
     */
    protected function availableTransitions(User $user, Model $publishable): array
    {
        return collect($publishable::publishingTransitions())
            ->filter(fn (PublishingTransition $transition) => $user->can('transition', [$publishable, $transition]))
            ->map(fn (PublishingTransition $transition) => [
                'value' => $transition->value,
                'label' => $transition->label(),
                'requires_comment' => $transition->requiresComment(),
            ])
            ->values()
            ->all();
    }

    /**
     * Format a stored UTC time in UK time.
     */
    protected function displayTime(?CarbonInterface $time, string $format = 'D j M Y, H:i'): ?string
    {
        return $time?->setTimezone(config('app.display_timezone'))->format($format);
    }
}
