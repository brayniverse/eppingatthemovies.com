<?php

namespace Database\Factories;

use App\Enums\PublishingStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'status' => PublishingStatus::Approved,
            'title' => $title,
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(),
            'content' => fake()->paragraphs(3, true),
            'cover_image_path' => null,
            'visible_after' => null,
            'user_id' => User::factory(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => PublishingStatus::Draft]);
    }

    public function inReview(): static
    {
        return $this->state(fn () => ['status' => PublishingStatus::InReview]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => ['visible_after' => now()->addWeek()]);
    }
}
