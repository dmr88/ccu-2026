<?php

namespace Database\Factories;

use App\Enums\DealStatus;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Deal>
 */
class DealFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'designer_id' => User::factory()->designer(),
            'status' => DealStatus::New,
            'brief' => [
                'room_type' => fake()->randomElement(['Кухня', 'Гостиная', 'Спальня', 'Квартира целиком']),
                'area_m2' => fake()->numberBetween(20, 200),
                'budget' => fake()->numberBetween(5, 50) * 100000,
                'deadline_weeks' => fake()->numberBetween(2, 12),
                'description' => fake()->paragraph(),
            ],
        ];
    }

    public function discussion(): static
    {
        return $this->state(fn () => [
            'status' => DealStatus::Discussion,
            'first_response_at' => now()->subDays(fake()->numberBetween(1, 10)),
        ]);
    }

    public function inProgress(): static
    {
        return $this->discussion()->state(fn () => ['status' => DealStatus::InProgress]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => DealStatus::Completed,
            'first_response_at' => now()->subDays(fake()->numberBetween(30, 60)),
            'completed_at' => now()->subDays(fake()->numberBetween(1, 29)),
        ]);
    }

    public function cancelled(string $reason = 'Не сошлись в бюджете'): static
    {
        return $this->state(fn () => [
            'status' => DealStatus::Cancelled,
            'cancel_reason' => $reason,
        ]);
    }
}
