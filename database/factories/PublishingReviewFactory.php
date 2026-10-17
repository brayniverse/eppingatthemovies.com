<?php

namespace Database\Factories;

use App\Enums\PublishingTransition;
use App\Models\PublishingReview;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PublishingReview>
 */
class PublishingReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reviewable_type' => (new Screening)->getMorphClass(),
            'reviewable_id' => Screening::factory(),
            'user_id' => User::factory(),
            'transition' => PublishingTransition::Submit,
            'from_status' => PublishingTransition::Submit->fromStatuses()[0],
            'to_status' => PublishingTransition::Submit->to(),
            'comment' => null,
        ];
    }
}
