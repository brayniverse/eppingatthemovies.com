<?php

namespace Database\Factories;

use App\Enums\VolunteerRoleIcon;
use App\Models\VolunteerRole;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VolunteerRole>
 */
class VolunteerRoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->jobTitle(),
            'icon' => fake()->randomElement(VolunteerRoleIcon::cases()),
            'need' => 'Always welcome',
            'is_urgent' => false,
            'skills' => ['A friendly face'],
            'commitment' => 'On a screening night',
            'blurb' => fake()->sentence(),
            'role_id' => null,
            'is_visible' => true,
            'is_accepting_applications' => true,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_visible' => false]);
    }

    public function notAcceptingApplications(): static
    {
        return $this->state(fn () => ['is_accepting_applications' => false]);
    }
}
