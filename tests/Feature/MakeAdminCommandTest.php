<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_promotes_user_to_admin(): void
    {
        $user = User::factory()->customer()->create(['email' => 'future-admin@example.test']);

        $this->artisan('user:make-admin', ['email' => $user->email])
            ->assertExitCode(0);

        $this->assertSame(UserRole::Admin, $user->refresh()->role);
    }

    public function test_command_fails_for_unknown_email(): void
    {
        $this->artisan('user:make-admin', ['email' => 'missing@example.test'])
            ->assertExitCode(1);
    }
}
