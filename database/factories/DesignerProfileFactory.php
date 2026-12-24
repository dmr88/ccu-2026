<?php

namespace Database\Factories;

use App\Models\DesignerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DesignerProfile>
 */
class DesignerProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->designer(),
            'slug' => fn (array $attributes) => Str::slug(User::find($attributes['user_id'])?->name ?? fake()->name())
                .'-'.fake()->unique()->numberBetween(100, 99999),
            'bio' => fake()->paragraphs(2, true),
            'experience_years' => fake()->numberBetween(1, 20),
            'services' => [
                ['name' => 'Дизайн-проект квартиры', 'price_from' => fake()->randomElement([5000, 7000, 10000]) * 100],
                ['name' => 'Консультация', 'price_from' => fake()->randomElement([15000, 20000, 30000])],
                ['name' => 'Авторский надзор', 'price_from' => fake()->randomElement([100000, 150000, 200000])],
            ],
            'instagram' => fake()->optional()->userName(),
            'is_verified' => fake()->boolean(40),
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['is_verified' => true]);
    }

    public function pro(int $days = 30): static
    {
        return $this->state(fn () => ['pro_until' => now()->addDays($days)]);
    }
}
