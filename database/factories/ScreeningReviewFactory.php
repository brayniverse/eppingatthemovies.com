<?php

namespace Database\Factories;

use App\Enums\ScreeningTransition;
use App\Models\Screening;
use App\Models\ScreeningReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScreeningReview>
 */
class ScreeningReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'screening_id' => Screening::factory(),
            'user_id' => User::factory(),
            'transition' => ScreeningTransition::Submit,
            'from_status' => ScreeningTransition::Submit->fromStatuses()[0],
            'to_status' => ScreeningTransition::Submit->to(),
            'comment' => null,
        ];
    }
}
