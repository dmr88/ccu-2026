<?php

namespace Tests\Feature;

use App\Enums\ModerationStatus;
use App\Models\City;
use App\Models\Deal;
use App\Models\DesignerProfile;
use App\Models\Project;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_contacts_are_hidden_from_guests_and_visible_to_authenticated_users(): void
    {
        $city = City::create(['name' => 'Алматы', 'slug' => 'almaty']);
        $designer = User::factory()->designer()->create([
            'city_id' => $city->id,
            'phone' => '+7 777 123 45 67',
            'email' => 'designer-contacts@example.test',
        ]);
        $profile = DesignerProfile::factory()->create([
            'user_id' => $designer->id,
            'slug' => 'aliya-contacts',
        ]);

        $this->get(route('designers.show', $profile))
            ->assertOk()
            ->assertDontSee('+7 777 123 45 67')
            ->assertDontSee('designer-contacts@example.test')
            ->assertSee('Контакты доступны только авторизованным пользователям');

        $viewer = User::factory()->customer()->create();

        $this->actingAs($viewer)
            ->get(route('designers.show', $profile))
            ->assertOk()
            ->assertSee('+7 777 123 45 67')
            ->assertSee('designer-contacts@example.test');
    }

    public function test_pinned_project_is_shown_first_and_only_approved_reviews_appear(): void
    {
        $designer = User::factory()->designer()->create();
        $first = Project::factory()->approved()->create([
            'designer_id' => $designer->id,
            'title' => 'Обычный свежий кейс',
            'published_at' => now(),
        ]);
        $pinned = Project::factory()->approved()->create([
            'designer_id' => $designer->id,
            'title' => 'Закреплённый кейс',
            'published_at' => now()->subDays(30),
        ]);
        Project::factory()->pending()->create([
            'designer_id' => $designer->id,
            'title' => 'Скрытый черновик',
        ]);

        $profile = DesignerProfile::factory()->create([
            'user_id' => $designer->id,
            'slug' => 'pinned-test',
            'pinned_project_id' => $pinned->id,
        ]);

        $dealApproved = Deal::factory()->completed()->create(['designer_id' => $designer->id]);
        Review::factory()->create([
            'deal_id' => $dealApproved->id,
            'status' => ModerationStatus::Approved,
            'text' => 'Очень понравилась работа дизайнера, всё выполнено в срок и аккуратно!',
        ]);

        $dealPending = Deal::factory()->completed()->create(['designer_id' => $designer->id]);
        Review::factory()->create([
            'deal_id' => $dealPending->id,
            'status' => ModerationStatus::Pending,
            'text' => 'Неопубликованный отзыв, который не должен быть виден.',
        ]);

        $response = $this->get(route('designers.show', $profile))->assertOk();

        $response->assertSeeInOrder([$pinned->title, $first->title]);
        $response->assertDontSee('Скрытый черновик');
        $response->assertSee('Очень понравилась работа дизайнера');
        $response->assertDontSee('Неопубликованный отзыв');
    }
}
