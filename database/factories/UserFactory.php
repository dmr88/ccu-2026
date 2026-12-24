<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\City;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Customer,
            'city_id' => fn () => City::query()->inRandomOrder()->value('id'),
            'phone' => fake()->numerify('+7 7## ### ## ##'),
            'is_blocked' => false,
            'referral_code' => Str::lower(Str::random(10)),
        ];
    }

    public function customer(): static
    {
        return $this->state(fn () => ['role' => UserRole::Customer]);
    }

    public function designer(): static
    {
        return $this->state(fn () => ['role' => UserRole::Designer]);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => UserRole::Admin]);
    }

    public function blocked(string $reason = 'Нарушение правил платформы'): static
    {
        return $this->state(fn () => [
            'is_blocked' => true,
            'block_reason' => $reason,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
