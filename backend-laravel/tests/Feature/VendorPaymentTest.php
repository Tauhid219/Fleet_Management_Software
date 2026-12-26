<?php

namespace Tests\Feature;

use App\Models\Maintenance;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VendorPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    private function pay(Maintenance $maintenance, float $amount)
    {
        return $this->postJson('/api/vendor-payments', ['maintenance_id' => $maintenance->id, 'paid_amount' => $amount, 'payment_date' => '2026-12-05']);
    }

    private function change(Maintenance $maintenance, array $changes)
    {
        return $this->putJson("/api/maintenances/{$maintenance->id}", $changes + ['parts' => []] + $maintenance->toArray());
    }

    public function test_instalments_stay_within_the_cost(): void
    {
        $maintenance = Maintenance::factory()->create(['cost' => '1000.30']);

        $this->pay($maintenance, 1000.31)->assertJsonValidationErrors(['paid_amount' => 'Only 1000.30 is left to pay']);
        $id = $this->pay($maintenance, 0.1)->assertCreated()->assertJsonPath('data.vendor_id', $maintenance->vendor_id)
            ->assertJsonPath('data.vendor_name', $maintenance->vendor->name)->json('data.id');
        $this->getJson("/api/maintenances/{$maintenance->id}")->assertJsonPath('data.paid', '0.10')->assertJsonPath('data.due', '1000.20');
        $this->pay($maintenance, 1000.2)->assertCreated();
        $this->pay($maintenance, 0.01)->assertJsonValidationErrors(['paid_amount' => 'Only 0.00 is left to pay']);
        $this->getJson('/api/maintenances')->assertJsonPath('data.0.paid', '1000.30')->assertJsonPath('data.0.due', '0.00');

        $input = ['maintenance_id' => $maintenance->id, 'payment_date' => '2026-12-06'];
        $this->putJson("/api/vendor-payments/$id", $input + ['paid_amount' => 0.11])->assertJsonValidationErrors(['paid_amount' => 'Only 0.10 is left to pay']);
        $this->putJson("/api/vendor-payments/$id", $input + ['paid_amount' => 0.05])->assertOk()->assertJsonPath('data.paid_amount', '0.05');
        $this->deleteJson("/api/vendor-payments/$id")->assertNoContent();
        $this->pay($maintenance, 0.1)->assertCreated();
    }

    public function test_moving_a_payment_takes_the_vendor_and_limit_of_the_other_maintenance(): void
    {
        $payment = VendorPayment::factory()->create();
        [$cheap, $other] = [Maintenance::factory()->create(['cost' => 999]), Maintenance::factory()->create()];
        $input = ['paid_amount' => 1000, 'payment_date' => '2026-12-06'];

        $this->putJson("/api/vendor-payments/{$payment->id}", ['maintenance_id' => $cheap->id] + $input)->assertJsonValidationErrors('paid_amount');
        $this->putJson("/api/vendor-payments/{$payment->id}", ['maintenance_id' => $other->id] + $input)->assertOk()->assertJsonPath('data.vendor_id', $other->vendor_id);
    }

    public function test_paid_maintenance_is_protected(): void
    {
        $maintenance = Maintenance::factory()->create();
        $vendor = Vendor::factory()->create();
        $this->pay($maintenance, 3000)->assertCreated();

        $this->change($maintenance, ['vendor_id' => $vendor->id])->assertJsonValidationErrors('vendor_id');
        $this->change($maintenance, ['cost' => '2999.99'])->assertJsonValidationErrors(['cost' => '3000.00 has already been paid']);
        $this->deleteJson("/api/maintenances/{$maintenance->id}")->assertConflict();
        $this->change($maintenance, ['cost' => '3000.00', 'details' => 'Changed'])->assertOk()->assertJsonPath('data.due', '0.00');

        VendorPayment::query()->delete();
        $this->change($maintenance, ['cost' => 1, 'vendor_id' => $vendor->id])->assertOk();
        $this->deleteJson("/api/maintenances/{$maintenance->id}")->assertNoContent();
    }

    public function test_bad_input_is_rejected(): void
    {
        $fields = ['maintenance_id', 'paid_amount', 'payment_date'];

        $this->postJson('/api/vendor-payments')->assertJsonValidationErrors($fields);
        $this->postJson('/api/vendor-payments', ['maintenance_id' => 999, 'paid_amount' => 0, 'payment_date' => 'x'])->assertJsonValidationErrors($fields);
    }

    public function test_list_is_newest_first_and_filtered(): void
    {
        $old = VendorPayment::factory()->create();
        $new = VendorPayment::factory()->create(['payment_date' => '2026-12-20']);

        $this->getJson('/api/vendor-payments')->assertJsonPath('data.*.id', [$new->id, $old->id]);
        $this->getJson("/api/vendor-payments?vendor_id={$old->vendor_id}")->assertJsonPath('data.*.id', [$old->id]);
        $this->getJson("/api/vendor-payments?maintenance_id={$new->maintenance_id}")->assertJsonPath('data.*.id', [$new->id]);
    }
}
