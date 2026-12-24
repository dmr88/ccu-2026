<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\City;
use App\Models\Project;
use App\Models\RoomType;
use App\Models\Style;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $area = fake()->numberBetween(25, 250);
        $budgetMin = fake()->numberBetween(5, 60) * 100000;
        $title = fake()->randomElement([
            'Квартира в ЖК', 'Светлая кухня-гостиная', 'Уютная спальня', 'Детская для двоих',
            'Апартаменты у гор', 'Дом за городом', 'Офис IT-компании', 'Кофейня у парка',
        ]).', '.$area.' м²';

        return [
            'designer_id' => User::factory()->designer(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 999999),
            'description' => fake()->paragraphs(3, true),
            'room_type_id' => fn () => RoomType::query()->inRandomOrder()->value('id'),
            'style_id' => fn () => Style::query()->inRandomOrder()->value('id'),
            'city_id' => fn () => City::query()->inRandomOrder()->value('id'),
            'area_m2' => $area,
            'duration_weeks' => fake()->numberBetween(2, 16),
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMin + fake()->numberBetween(1, 30) * 100000,
            'status' => ProjectStatus::Draft,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => ProjectStatus::Pending]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => ProjectStatus::Approved,
            'published_at' => fake()->dateTimeBetween('-60 days'),
        ]);
    }

    public function rejected(string $reason = 'Недостаточно фотографий'): static
    {
        return $this->state(fn () => [
            'status' => ProjectStatus::Rejected,
            'reject_reason' => $reason,
        ]);
    }

    public function editorsChoice(): static
    {
        return $this->approved()->state(fn () => ['is_editors_choice' => true]);
    }
}
