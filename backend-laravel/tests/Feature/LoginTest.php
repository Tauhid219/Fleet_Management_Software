<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function login(User $user, string $password = 'password')
    {
        return $this->postJson('/api/login', ['email' => $user->email, 'password' => $password]);
    }

    public function test_admin_logs_in_and_uses_the_token(): void
    {
        $user = User::factory()->create();

        $response = $this->login($user)->assertOk()
            ->assertJsonPath('user', ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => 'admin']);

        $this->withToken($response->json('token'))->getJson('/api/me')
            ->assertOk()->assertJsonPath('data.id', $user->id)->assertJsonMissingPath('data.password');
    }

    public function test_wrong_password_and_unknown_email_get_the_same_answer(): void
    {
        $wrong = $this->login(User::factory()->create(), 'wrong')->assertUnprocessable();
        $unknown = $this->postJson('/api/login', ['email' => 'nobody@example.com', 'password' => 'x'])->assertUnprocessable();

        $this->assertSame($wrong->json(), $unknown->json());
    }

    #[TestWith([UserRole::Driver])]
    #[TestWith([UserRole::Customer])]
    public function test_only_admins_can_log_in(UserRole $role): void
    {
        $this->login(User::factory()->create(['role' => $role]))->assertUnprocessable();
    }

    public function test_malformed_input_is_rejected(): void
    {
        $this->postJson('/api/login')->assertJsonValidationErrors(['email', 'password']);
        $this->postJson('/api/login', ['email' => ['a'], 'password' => ['b']])->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_sixth_failed_login_in_a_minute_is_blocked(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->login($user, 'wrong')->assertUnprocessable();
        }

        $this->login($user)->assertTooManyRequests();
        $this->login(User::factory()->create())->assertOk();

        $this->travel(61)->seconds();
        $this->login($user)->assertOk();
    }

    public function test_successful_logins_are_not_limited(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 7; $i++) {
            $this->login($user)->assertOk();
        }
    }

    public function test_logout_ends_only_the_current_token(): void
    {
        $user = User::factory()->create();
        [$first, $second] = [$this->login($user)->json('token'), $this->login($user)->json('token')];

        $this->withToken($first)->postJson('/api/logout')->assertNoContent();

        $this->app['auth']->forgetGuards();
        $this->withToken($first)->getJson('/api/me')->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $this->withToken($second)->getJson('/api/me')->assertOk();
    }

    public function test_token_expires_after_eight_hours(): void
    {
        $token = $this->login(User::factory()->create())->json('token');

        $this->travel(479)->minutes();
        $this->withToken($token)->getJson('/api/me')->assertOk();

        $this->travel(2)->minutes();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }
}
