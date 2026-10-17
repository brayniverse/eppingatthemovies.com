<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerApplication>
 */
class VolunteerApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'volunteer_role_id' => VolunteerRole::factory(),
            'user_id' => User::factory(),
            'status' => ApplicationStatus::Pending,
            'name' => fake()->name(),
            'phone' => null,
            'message' => null,
        ];
    }

    public function declined(): static
    {
        return $this->state(fn () => ['status' => ApplicationStatus::Declined, 'decided_at' => now()]);
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => ApplicationStatus::Approved, 'decided_at' => now()]);
    }
}
