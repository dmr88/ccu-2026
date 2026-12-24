<?php

namespace Tests\Unit;

use App\Models\City;
use App\Models\DesignerProfile;
use App\Models\Project;
use App\Models\User;
use App\Services\ProfileCompletenessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileCompletenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_completeness_is_zero_when_nothing_is_filled(): void
    {
        $designer = User::factory()->designer()->create([
            'avatar' => null,
            'city_id' => null,
        ]);
        DesignerProfile::factory()->create([
            'user_id' => $designer->id,
            'bio' => 'Коротко',
            'services' => [],
        ]);

        $result = (new ProfileCompletenessService)->evaluate($designer);

        $this->assertSame(0, $result['percent']);
        $this->assertSame(0.0, $result['score']);
    }

    public function test_completeness_is_hundred_when_all_five_criteria_are_met(): void
    {
        $city = City::create(['name' => 'Алматы', 'slug' => 'almaty']);
        $designer = User::factory()->designer()->create([
            'avatar' => 'avatars/test.webp',
            'city_id' => $city->id,
        ]);
        DesignerProfile::factory()->create([
            'user_id' => $designer->id,
            'bio' => str_repeat('А', 210),
            'services' => [['name' => 'Дизайн-проект', 'price_from' => 100000]],
        ]);
        Project::factory()->count(3)->approved()->create(['designer_id' => $designer->id]);

        $result = (new ProfileCompletenessService)->evaluate($designer);

        $this->assertSame(100, $result['percent']);
        $this->assertSame(1.0, $result['score']);
    }
}
