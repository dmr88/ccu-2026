<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\City;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_designer_can_register_and_gets_profile_and_verification_email(): void
    {
        Notification::fake();

        $city = City::create(['name' => 'Алматы', 'slug' => 'almaty']);

        $response = $this->post('/register', [
            'name' => 'Айжан Серикова',
            'email' => 'aizhan@example.test',
            'role' => UserRole::Designer->value,
            'city_id' => $city->id,
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
            'consent' => '1',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $user = User::firstWhere('email', 'aizhan@example.test');
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Designer, $user->role);
        $this->assertNotNull($user->designerProfile);
        $this->assertNotNull($user->referral_code);
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_cannot_register_as_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Злоумышленник',
            'email' => 'hacker@example.test',
            'role' => UserRole::Admin->value,
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
            'consent' => '1',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'hacker@example.test']);
    }

    public function test_blocked_user_cannot_login_and_sees_reason(): void
    {
        $user = User::factory()->blocked('Спам в заявках')->create([
            'email' => 'blocked@example.test',
            'password' => Hash::make('Secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Спам в заявках', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'user@example.test',
            'password' => Hash::make('Correct123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'user@example.test',
                'password' => 'WrongPass1',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'user@example.test',
            'password' => 'WrongPass1',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Слишком много попыток', session('errors')->first('email'));
    }

    public function test_designer_can_update_profile_and_password(): void
    {
        Storage::fake('public');

        $city = City::create(['name' => 'Астана', 'slug' => 'astana']);
        $user = User::factory()->designer()->create([
            'password' => Hash::make('OldPass123'),
        ]);
        $user->designerProfile()->create(['slug' => 'test-designer']);

        $this->actingAs($user)
            ->put('/account/profile', [
                'name' => 'Новое имя',
                'city_id' => $city->id,
                'phone' => '+7 701 111 22 33',
                'bio' => str_repeat('Опыт в дизайне интерьеров. ', 10),
                'experience_years' => 7,
                'instagram' => 'interior_studio',
                'services' => [
                    ['name' => 'Дизайн-проект', 'price_from' => 500000],
                ],
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 600, 600),
            ])
            ->assertRedirect();

        $user->refresh();
        $this->assertSame('Новое имя', $user->name);
        $this->assertSame($city->id, $user->city_id);
        $this->assertNotNull($user->avatar);
        $this->assertSame(7, $user->designerProfile->experience_years);
        $this->assertCount(1, $user->designerProfile->services);

        $this->actingAs($user)
            ->put('/account/password', [
                'current_password' => 'OldPass123',
                'password' => 'NewPass123',
                'password_confirmation' => 'NewPass123',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('NewPass123', $user->refresh()->password));
    }

    public function test_blocked_authenticated_user_is_logged_out_by_middleware(): void
    {
        $user = User::factory()->blocked('Нарушение правил')->create();

        $this->actingAs($user)
            ->get('/account')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
