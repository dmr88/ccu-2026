<?php

namespace Tests\Feature;

use App\Enums\DealStatus;
use App\Enums\ModerationStatus;
use App\Enums\ProjectStatus;
use App\Enums\UserRole;
use App\Models\Deal;
use App\Models\Project;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_demo_accounts_are_created_with_their_roles(): void
    {
        $this->assertSame(UserRole::Admin, User::firstWhere('email', 'admin@interiorhub.test')->role);
        $this->assertSame(UserRole::Designer, User::firstWhere('email', 'designer@interiorhub.test')->role);
        $this->assertSame(UserRole::Customer, User::firstWhere('email', 'customer@interiorhub.test')->role);
    }

    public function test_demo_data_meets_acceptance_minimum(): void
    {
        // Критерий приёмки 6: не менее 10 дизайнеров, 30 кейсов, 20 отзывов
        $this->assertGreaterThanOrEqual(10, User::where('role', UserRole::Designer)->count());
        $this->assertGreaterThanOrEqual(30, Project::where('status', ProjectStatus::Approved)->count());
        $this->assertGreaterThanOrEqual(20, Review::where('status', ModerationStatus::Approved)->count());
    }

    public function test_every_review_belongs_to_a_completed_deal_of_the_same_people(): void
    {
        Review::with('deal')->get()->each(function (Review $review) {
            $this->assertSame(DealStatus::Completed, $review->deal->status);
            $this->assertSame($review->deal->customer_id, $review->customer_id);
            $this->assertSame($review->deal->designer_id, $review->designer_id);
        });
    }

    public function test_designer_profile_is_linked_to_its_user(): void
    {
        $designer = User::firstWhere('email', 'designer@interiorhub.test');

        $this->assertSame('aliya-kassymova', $designer->designerProfile->slug);
        $this->assertCount(3, $designer->projects()->approved()->get());
    }

    public function test_counters_match_likes_and_favorites_tables(): void
    {
        Project::approved()->get()->each(function (Project $project) {
            $this->assertSame($project->likes()->count(), $project->likes_count);
            $this->assertSame($project->favorites()->count(), $project->favorites_count);
        });
    }

    public function test_demo_accounts_have_deals_in_every_active_status(): void
    {
        $customer = User::firstWhere('email', 'customer@interiorhub.test');

        $statuses = Deal::where('customer_id', $customer->id)->pluck('status');

        foreach ([DealStatus::New, DealStatus::Discussion, DealStatus::InProgress] as $status) {
            $this->assertContains($status, $statuses);
        }
    }
}
