<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private const PUBLIC_ROUTES = ['api/login'];

    public function test_every_api_route_except_login_needs_an_admin(): void
    {
        $driver = User::factory()->create(['role' => UserRole::Driver])->createToken('test')->plainTextToken;
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/') || in_array($route->uri(), self::PUBLIC_ROUTES, true)) {
                continue;
            }
            $uri = '/'.preg_replace('/\{[^}]+\}/', '1', $route->uri());
            $method = $route->methods()[0];

            $this->app['auth']->forgetGuards();
            $this->flushHeaders()->json($method, $uri)->assertUnauthorized();
            $this->app['auth']->forgetGuards();
            $this->withToken($driver)->json($method, $uri)->assertForbidden();
            $checked++;
        }

        $this->assertGreaterThan(0, $checked);
    }

    public function test_a_demoted_or_deleted_admin_loses_access_at_once(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $this->withToken($token)->getJson('/api/me')->assertOk();

        $user->forceFill(['role' => UserRole::Driver])->save();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me')->assertForbidden();

        $user->delete();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_guest_without_json_header_gets_401_instead_of_a_redirect(): void
    {
        $this->get('/api/me')->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_only_the_react_app_is_allowed_by_cors(): void
    {
        config(['cors.allowed_origins' => ['http://localhost:3000']]);
        $preflight = fn (string $origin) => $this->call('OPTIONS', '/api/me', server: [
            'HTTP_ORIGIN' => $origin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
        ])->headers->get('Access-Control-Allow-Origin');

        $this->assertSame('http://localhost:3000', $preflight('http://localhost:3000'));
        $this->assertNotSame('http://evil.test', $preflight('http://evil.test'));
    }
}
