<?php

namespace Tests\Feature;

use App\Enums\ProjectImageKind;
use App\Enums\ProjectStatus;
use App\Models\City;
use App\Models\Project;
use App\Models\RoomType;
use App\Models\Style;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_designer_project_routes(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('account.projects.index'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('account.projects.create'))
            ->assertForbidden();
    }

    public function test_unverified_designer_cannot_create_project(): void
    {
        $designer = User::factory()->designer()->unverified()->create();

        $this->actingAs($designer)
            ->get(route('account.projects.create'))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($designer)
            ->post(route('account.projects.store'), ['title' => 'Тестовый кейс'])
            ->assertForbidden();
    }

    public function test_designer_can_create_project_upload_images_and_submit_for_moderation(): void
    {
        Storage::fake('public');

        $designer = User::factory()->designer()->create();
        $city = City::create(['name' => 'Алматы', 'slug' => 'almaty']);
        $style = Style::create(['name' => 'Лофт', 'slug' => 'loft']);
        $roomType = RoomType::create(['name' => 'Квартира', 'slug' => 'kvartira']);
        $tag = Tag::create(['name' => 'кирпич', 'slug' => 'kirpich']);

        $this->actingAs($designer)
            ->post(route('account.projects.store'), [
                'title' => 'Лофт в Алматы',
                'description' => 'Задача и решение проекта.',
                'city_id' => $city->id,
                'style_id' => $style->id,
                'room_type_id' => $roomType->id,
                'area_m2' => 75,
                'duration_weeks' => 8,
                'budget_min' => 1500000,
                'budget_max' => 3000000,
                'tags' => [$tag->id],
                'images' => [
                    UploadedFile::fake()->image('photo1.jpg', 800, 600),
                    UploadedFile::fake()->image('photo2.png', 800, 600),
                    UploadedFile::fake()->image('photo3.jpg', 800, 600),
                ],
                'submit_for_moderation' => '1',
            ])
            ->assertRedirect();

        $project = Project::firstWhere('title', 'Лофт в Алматы');
        $this->assertNotNull($project);
        $this->assertSame(ProjectStatus::Pending, $project->status);
        $this->assertCount(3, $project->images);
        $this->assertSame(1, $project->images()->where('is_cover', true)->count());
        $this->assertCount(1, $project->tags);

        $firstImage = $project->images()->first();
        $this->actingAs($designer)
            ->patch(route('account.projects.images.kind', [$project, $firstImage]), [
                'kind' => ProjectImageKind::Before->value,
            ])
            ->assertRedirect();

        $this->assertSame(ProjectImageKind::Before, $firstImage->refresh()->kind);
    }

    public function test_editing_approved_project_returns_it_to_moderation(): void
    {
        $designer = User::factory()->designer()->create();
        $project = Project::factory()->approved()->create([
            'designer_id' => $designer->id,
            'title' => 'Опубликованный проект',
        ]);

        $this->actingAs($designer)
            ->put(route('account.projects.update', $project), [
                'title' => 'Обновлённый проект',
                'description' => 'Новое описание.',
            ])
            ->assertRedirect();

        $project->refresh();
        $this->assertSame('Обновлённый проект', $project->title);
        $this->assertSame(ProjectStatus::Pending, $project->status);
        $this->assertNull($project->published_at);
    }

    public function test_other_designer_cannot_edit_or_view_draft(): void
    {
        $owner = User::factory()->designer()->create();
        $intruder = User::factory()->designer()->create();
        $draft = Project::factory()->create(['designer_id' => $owner->id]);

        $this->actingAs($intruder)
            ->get(route('account.projects.edit', $draft))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->get(route('projects.show', $draft))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('projects.show', $draft))
            ->assertOk();
    }

    public function test_project_views_are_counted_once_per_day_per_user(): void
    {
        $project = Project::factory()->approved()->create(['views_count' => 0]);
        $viewer = User::factory()->customer()->create();

        $this->actingAs($viewer)->get(route('projects.show', $project))->assertOk();
        $this->actingAs($viewer)->get(route('projects.show', $project))->assertOk();

        $this->assertSame(1, $project->refresh()->views_count);
    }

    public function test_soft_deleting_project_hides_it_from_public_route(): void
    {
        $designer = User::factory()->designer()->create();
        $project = Project::factory()->approved()->create(['designer_id' => $designer->id]);

        $this->actingAs($designer)
            ->delete(route('account.projects.destroy', $project))
            ->assertRedirect(route('account.projects.index'));

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
        $this->get(route('projects.show', $project->slug))->assertNotFound();
    }
}
