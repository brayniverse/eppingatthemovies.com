<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venue>
 */
class VenueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company().' Hall',
            'address' => fake()->streetAddress()."\n".fake()->postcode(),
            'capacity' => 120,
            'notes' => null,
        ];
    }

    /**
     * Indicate that the venue has been archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
