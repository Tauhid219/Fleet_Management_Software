<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $me;

    protected function setUp(): void
    {
        parent::setUp();
        $this->me = User::factory()->create(['name' => 'Me']);
        $this->withToken($this->me->createToken('test')->plainTextToken);
    }

    private function canLogIn(string $email, string $password): bool
    {
        return $this->postJson('/api/login', compact('email', 'password'))->isOk();
    }

    public function test_admin_is_created_and_can_log_in(): void
    {
        $this->postJson('/api/admins', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'long-enough', 'role' => 'driver'])
            ->assertCreated()->assertJsonPath('data.role', 'admin')->assertJsonMissingPath('data.password');

        $this->assertTrue($this->canLogIn('new@example.com', 'long-enough'));
    }

    public function test_bad_input_is_rejected(): void
    {
        $this->postJson('/api/admins')->assertJsonValidationErrors(['name', 'email', 'password']);
        $this->postJson('/api/admins', ['name' => 'X', 'email' => $this->me->email, 'password' => 'short'])
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_blank_password_keeps_the_old_one(): void
    {
        $this->putJson("/api/admins/{$this->me->id}", ['name' => 'Renamed', 'email' => $this->me->email, 'password' => ''])
            ->assertOk()->assertJsonPath('data.name', 'Renamed');

        $this->assertTrue($this->canLogIn($this->me->email, 'password'));
    }

    public function test_new_password_ends_the_other_logins_only(): void
    {
        $this->me->createToken('other device');
        $colleague = User::factory()->create();
        $colleague->createToken('colleague');

        $this->putJson("/api/admins/{$this->me->id}", ['name' => 'Me', 'email' => $this->me->email, 'password' => 'new-password'])->assertOk();

        $this->assertSame(['test'], $this->me->tokens()->pluck('name')->all());
        $this->assertSame(1, $colleague->tokens()->count());
        $this->assertTrue($this->canLogIn($this->me->email, 'new-password'));
        $this->assertFalse($this->canLogIn($this->me->email, 'password'));
    }

    public function test_another_admin_can_be_deleted_but_not_oneself(): void
    {
        $other = User::factory()->create();
        $other->createToken('x');

        $this->deleteJson("/api/admins/{$other->id}")->assertNoContent();
        $this->deleteJson("/api/admins/{$this->me->id}")->assertUnprocessable();

        $this->assertModelMissing($other);
        $this->assertModelExists($this->me);
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_drivers_and_customers_are_out_of_reach(): void
    {
        $driver = User::factory()->create(['role' => UserRole::Driver]);

        $this->getJson('/api/admins')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/admins/{$driver->id}")->assertNotFound();
        $this->putJson("/api/admins/{$driver->id}", ['name' => 'X', 'email' => 'x@example.com'])->assertNotFound();
        $this->deleteJson("/api/admins/{$driver->id}")->assertNotFound();
    }
}
