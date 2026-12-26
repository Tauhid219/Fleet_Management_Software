<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    private const INPUT = ['name' => 'Rina', 'phone' => '01700000000', 'email' => 'rina@example.com', 'address' => 'Dhaka', 'status' => 'active'];

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_customers_can_be_managed(): void
    {
        $id = $this->postJson('/api/customers', self::INPUT)->assertCreated()->assertJson(['data' => self::INPUT])->json('data.id');
        $this->assertDatabaseCount('users', 1);

        $this->putJson("/api/customers/$id", ['email' => null, 'status' => 'inactive'] + self::INPUT)
            ->assertOk()->assertJsonPath('data.email', null)->assertJsonPath('data.status', 'inactive');
        $this->getJson('/api/customers')->assertJsonCount(1, 'data');
        $this->getJson("/api/customers/$id")->assertJsonPath('data.name', 'Rina');
        $this->deleteJson("/api/customers/$id")->assertNoContent();
        $this->assertDatabaseCount('customers', 0);
    }

    public function test_bad_input_is_rejected(): void
    {
        $this->postJson('/api/customers')->assertJsonValidationErrors(['name', 'phone', 'address', 'status']);
        $this->postJson('/api/customers', ['email' => 'x', 'status' => 'x'] + self::INPUT)->assertJsonValidationErrors(['email', 'status']);
    }

    public function test_deleting_a_customer_deletes_only_a_customer_account(): void
    {
        $account = User::factory()->create(['role' => UserRole::Customer]);
        $admin = User::factory()->create();

        foreach ([$account, $admin] as $user) {
            $customer = Customer::factory()->create();
            $customer->user()->associate($user)->save();
            $this->putJson("/api/customers/{$customer->id}", self::INPUT)->assertOk();
            $this->deleteJson("/api/customers/{$customer->id}")->assertNoContent();
        }

        $this->assertModelMissing($account);
        $this->assertSame($admin->only('name', 'email', 'role', 'password'), $admin->fresh()->only('name', 'email', 'role', 'password'));
    }

    public function test_customer_with_bookings_is_kept_with_the_account(): void
    {
        $this->seed();

        $this->deleteJson('/api/customers/6')->assertConflict();

        $this->assertModelExists(Customer::find(6));
        $this->assertModelExists(User::find(24));
    }
}
