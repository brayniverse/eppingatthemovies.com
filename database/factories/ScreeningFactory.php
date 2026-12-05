<?php

namespace Database\Factories;

use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Screening>
 */
class ScreeningFactory extends Factory
{
    public function definition(): array
    {
        return [
            'status' => PublishingStatus::Approved,
            'imdb_id' => null,
            'tmdb_id' => null,
            'starts_at' => now()->addDays(fake()->numberBetween(1, 180))->format('Y-m-d').' 19:30:00',
            'venue_id' => Venue::factory(),
            'adult_price' => 700,
            'child_price' => 250,
            'capacity' => null,
            'visible_after' => null,
            'title' => fake()->catchPhrase(),
            'director' => null,
            'year' => null,
            'runtime' => null,
            'certificate' => null,
            'synopsis' => null,
            'cast' => null,
            'poster_url' => null,
            'backdrop_url' => null,
            'eventbrite_url' => null,
        ];
    }

    /**
     * A screening already linked to an Eventbrite event with Adult and Child ticket classes.
     */
    public function onEventbrite(string $eventId = '1001'): static
    {
        return $this->state(fn () => [
            'eventbrite_event_id' => $eventId,
            'eventbrite_url' => "https://www.eventbrite.co.uk/e/film-tickets-{$eventId}",
            'eventbrite_ticket_classes' => ['adult' => '2001', 'child' => '2002'],
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => PublishingStatus::Draft]);
    }

    public function inReview(): static
    {
        return $this->state(fn () => ['status' => PublishingStatus::InReview]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => ['status' => PublishingStatus::Cancelled]);
    }

    /**
     * A draft with only a title, missing everything else needed to publish it.
     */
    public function bareDraft(): static
    {
        return $this->draft()->state(fn () => [
            'starts_at' => null,
            'venue_id' => null,
            'adult_price' => null,
        ]);
    }

    public function visible(): static
    {
        return $this->state(fn () => ['visible_after' => null]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['visible_after' => now()->addDays(7)]);
    }

    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => now()->subDays(fake()->numberBetween(1, 180))->format('Y-m-d').' 19:30:00']);
    }

    public function withoutChildPrice(): static
    {
        return $this->state(fn () => ['child_price' => null]);
    }

    public function withTitle(string $title): static
    {
        return $this->state(fn () => ['title' => $title]);
    }
}
