<?php

namespace Database\Factories;

use App\Models\Screening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Screening>
 */
class ScreeningFactory extends Factory
{
    public function definition(): array
    {
        return [
            'imdb_id' => null,
            'tmdb_id' => null,
            'starts_at' => fake()->dateTimeBetween('now', '+6 months')->format('Y-m-d') . ' 19:30:00',
            'location' => 'Epping Community Centre',
            'adult_price' => 700,
            'child_price' => 250,
            'visible_after' => null,
            'title' => null,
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
        return $this->state(fn () => ['starts_at' => fake()->dateTimeBetween('-6 months', '-1 day')->format('Y-m-d') . ' 19:30:00']);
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
