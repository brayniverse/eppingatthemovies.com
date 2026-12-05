<?php

namespace Database\Factories;

use App\Models\NewsletterEdition;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<NewsletterEdition>
 */
class NewsletterEditionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subject = fake()->unique()->sentence(4);
        $content = '<p>'.fake()->paragraph().'</p>';

        return [
            'mailchimp_campaign_id' => Str::random(10),
            'subject' => $subject,
            'slug' => Str::slug($subject),
            'preview_text' => fake()->sentence(),
            'sent_at' => now()->subMinutes(fake()->numberBetween(1, 2 * 365 * 24 * 60)),
            'source_html' => "<html><body>{$content}</body></html>",
            'content_html' => $content,
            'is_hidden' => false,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_hidden' => true]);
    }
}
