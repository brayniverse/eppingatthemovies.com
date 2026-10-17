<?php

namespace Database\Factories;

use App\Enums\SponsorEnquiryStatus;
use App\Models\SponsorEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SponsorEnquiry>
 */
class SponsorEnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => SponsorEnquiryStatus::New,
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'organisation' => fake()->company(),
            'phone' => null,
            'message' => fake()->paragraph(),
            'notes' => null,
        ];
    }

    public function contacted(): static
    {
        return $this->state(fn () => ['status' => SponsorEnquiryStatus::Contacted]);
    }

    public function closed(): static
    {
        return $this->state(fn () => ['status' => SponsorEnquiryStatus::Closed, 'closed_at' => now()]);
    }
}
