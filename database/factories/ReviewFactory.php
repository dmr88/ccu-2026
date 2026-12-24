<?php

namespace Database\Factories;

use App\Enums\ModerationStatus;
use App\Models\Deal;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'deal_id' => Deal::factory()->completed(),
            'customer_id' => fn (array $attributes) => Deal::find($attributes['deal_id'])->customer_id,
            'designer_id' => fn (array $attributes) => Deal::find($attributes['deal_id'])->designer_id,
            'rating' => fake()->numberBetween(3, 5),
            'text' => fake()->realTextBetween(60, 300),
            'status' => ModerationStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => ModerationStatus::Approved]);
    }
}
