<?php

namespace Database\Seeders;

use App\Enums\DealStatus;
use App\Models\City;
use App\Models\Deal;
use App\Models\DesignerProfile;
use App\Models\Project;
use App\Models\Review;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Демо-данные для разработки и защиты (критерий приёмки 6):
 * 10 дизайнеров, 30 кейсов, 20 отзывов, сделки в разных статусах, лайки и избранное.
 * Пароль у всех демо-аккаунтов: password.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $almatyId = City::query()->where('slug', 'almaty')->value('id');

        User::factory()->admin()->create([
            'name' => 'Администратор',
            'email' => 'admin@interiorhub.test',
            'city_id' => $almatyId,
        ]);

        $mainDesigner = User::factory()->designer()->create([
            'name' => 'Алия Касымова',
            'email' => 'designer@interiorhub.test',
            'city_id' => $almatyId,
        ]);

        $mainCustomer = User::factory()->customer()->create([
            'name' => 'Иван Петров',
            'email' => 'customer@interiorhub.test',
            'city_id' => $almatyId,
        ]);

        $designers = collect([$mainDesigner])
            ->merge(User::factory()->designer()->count(9)->create());

        $customers = collect([$mainCustomer])
            ->merge(User::factory()->customer()->count(14)->create());

        DesignerProfile::factory()->verified()->create([
            'user_id' => $mainDesigner->id,
            'slug' => 'aliya-kassymova',
        ]);

        $designers->skip(1)->each(
            fn (User $designer) => DesignerProfile::factory()->create(['user_id' => $designer->id])
        );

        // 30 опубликованных кейсов (по 3 на дизайнера) и несколько на модерации и в черновиках
        $tagIds = Tag::query()->pluck('id');

        $designers->each(function (User $designer, int $index) use ($tagIds) {
            Project::factory()
                ->count(3)
                ->approved()
                ->state(['is_editors_choice' => $index < 2])
                ->create(['designer_id' => $designer->id])
                ->each(fn (Project $project) => $project->tags()->attach($tagIds->random(3)));
        });

        Project::factory()->pending()->create(['designer_id' => $mainDesigner->id]);
        Project::factory()->create(['designer_id' => $mainDesigner->id]);

        $this->seedLikesAndFavorites($customers, Project::query()->approved()->get());

        // 20 завершённых сделок с одобренными отзывами
        for ($i = 0; $i < 20; $i++) {
            $deal = Deal::factory()->completed()->create([
                'customer_id' => $customers->random()->id,
                'designer_id' => $designers->random()->id,
            ]);

            Review::factory()->approved()->create(['deal_id' => $deal->id]);
        }

        // Активные сделки демо-аккаунтов, чтобы в ЛК было что открыть
        foreach ([DealStatus::New, DealStatus::Discussion, DealStatus::InProgress, DealStatus::Cancelled] as $status) {
            $factory = match ($status) {
                DealStatus::New => Deal::factory(),
                DealStatus::Discussion => Deal::factory()->discussion(),
                DealStatus::InProgress => Deal::factory()->inProgress(),
                DealStatus::Cancelled => Deal::factory()->cancelled(),
            };

            $factory->create([
                'customer_id' => $mainCustomer->id,
                'designer_id' => $mainDesigner->id,
            ]);
        }
    }

    /**
     * @param  Collection<int, User>  $users
     * @param  Collection<int, Project>  $projects
     */
    private function seedLikesAndFavorites($users, $projects): void
    {
        foreach ($users as $user) {
            $liked = $projects->random(8);
            $user->likedProjects()->attach($liked->pluck('id'));
            $user->favoriteProjects()->attach($liked->random(3)->pluck('id'));
        }

        foreach ($projects as $project) {
            $project->forceFill([
                'likes_count' => $project->likes()->count(),
                'favorites_count' => $project->favorites()->count(),
                'views_count' => fake()->numberBetween(50, 2000),
            ])->save();
        }
    }
}
