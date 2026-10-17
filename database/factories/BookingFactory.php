<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Screening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'screening_id' => Screening::factory()->onEventbrite(),
            'eventbrite_order_id' => (string) fake()->unique()->numberBetween(100000, 999999),
            'email' => fake()->unique()->safeEmail(),
            'name' => fake()->name(),
            'status' => BookingStatus::Confirmed,
            'ticket_quantity' => 2,
            'tickets' => [['name' => 'Adult', 'quantity' => 2]],
            'placed_at' => now(),
        ];
    }

    public function refunded(): static
    {
        return $this->state(fn () => ['status' => BookingStatus::Refunded]);
    }
}
