<?php

namespace Tests\Feature;

use App\Models\Part;
use App\Models\PartStockIn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PartStockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(User::factory()->create());
    }

    private function stock(int $partId): int
    {
        return $this->getJson("/api/parts/$partId")->assertOk()->json('data.stock');
    }

    public function test_vendors_can_be_managed(): void
    {
        $input = ['name' => 'Garage', 'address' => 'Dhaka', 'phone' => '017', 'email' => 'g@example.com'];
        $id = $this->postJson('/api/vendors', $input)->assertCreated()->assertJson(['data' => $input])->json('data.id');
        $this->putJson("/api/vendors/$id", ['name' => 'Garage 2'])->assertOk()->assertJsonPath('data.name', 'Garage 2');
        $this->getJson('/api/vendors')->assertJsonCount(1, 'data');
        $this->postJson('/api/vendors', ['email' => 'x'])->assertJsonValidationErrors(['name', 'email']);
        $this->deleteJson("/api/vendors/$id")->assertNoContent();
    }

    public function test_parts_can_be_managed_and_show_their_stock(): void
    {
        $id = $this->postJson('/api/parts', ['name' => 'Tyre', 'details' => null, 'status' => 'active'])->assertCreated()->assertJsonPath('data.stock', 0)->json('data.id');
        $this->putJson("/api/parts/$id", ['name' => 'Tyre', 'status' => 'inactive'])->assertOk()->assertJsonPath('data.status', 'inactive');
        $this->postJson('/api/parts')->assertJsonValidationErrors(['name', 'status']);
        $this->deleteJson("/api/parts/$id")->assertNoContent();

        $this->seed();
        $this->getJson('/api/parts')->assertJsonPath('data.*.stock', [2, 0]);
        $this->assertSame(2, $this->stock(1));
        $this->deleteJson('/api/parts/1')->assertConflict();
    }

    public function test_stock_goes_up_and_down(): void
    {
        $part = Part::factory()->create();

        $in = $this->postJson('/api/part-stock-ins', ['part_id' => $part->id, 'qty' => 5, 'price' => '99.50', 'purchase_date' => '2026-12-01'])
            ->assertCreated()->assertJsonPath('data.part_name', $part->name)->json('data.id');
        $out = $this->postJson('/api/part-stock-outs', ['part_id' => $part->id, 'qty' => 5, 'out_date' => '2026-12-02'])->assertCreated()->json('data.id');
        $this->assertSame(0, $this->stock($part->id));

        $this->putJson("/api/part-stock-ins/$in", ['part_id' => $part->id, 'qty' => 8, 'price' => 1, 'purchase_date' => '2026-12-01'])->assertOk();
        $this->assertSame(3, $this->stock($part->id));
        $this->deleteJson("/api/part-stock-outs/$out")->assertNoContent();
        $this->assertSame(8, $this->stock($part->id));
        $this->getJson("/api/part-stock-ins?part_id={$part->id}")->assertJsonPath('meta.total', 1);
        $this->getJson('/api/part-stock-outs')->assertJsonPath('meta.total', 0);
    }

    public function test_nothing_can_push_the_stock_below_zero(): void
    {
        $in = PartStockIn::factory()->create(['qty' => 5]);
        $part = $in->part;
        $out = fn (int $qty) => ['part_id' => $part->id, 'qty' => $qty, 'out_date' => '2026-12-02'];
        $error = ['qty' => "Not enough {$part->name} in stock: 1 short."];

        $this->postJson('/api/part-stock-outs', $out(6))->assertJsonValidationErrors($error);
        $id = $this->postJson('/api/part-stock-outs', $out(4))->assertCreated()->json('data.id');
        $this->putJson("/api/part-stock-outs/$id", $out(6))->assertJsonValidationErrors($error);
        $this->putJson("/api/part-stock-outs/$id", $out(5))->assertOk();

        $purchase = ['price' => 1, 'purchase_date' => '2026-12-01'];
        $this->putJson("/api/part-stock-ins/{$in->id}", $purchase + ['part_id' => $part->id, 'qty' => 4])->assertJsonValidationErrors($error);
        $this->putJson("/api/part-stock-ins/{$in->id}", $purchase + ['part_id' => Part::factory()->create()->id, 'qty' => 5])->assertJsonValidationErrors('qty');
        $this->deleteJson("/api/part-stock-ins/{$in->id}")->assertJsonValidationErrors('qty');

        $this->assertSame(0, $this->stock($part->id));
        $this->assertDatabaseHas('part_stock_ins', ['id' => $in->id, 'part_id' => $part->id, 'qty' => 5]);
    }

    public function test_moving_a_stock_out_to_another_part_checks_the_new_part(): void
    {
        $id = $this->postJson('/api/part-stock-outs', ['part_id' => PartStockIn::factory()->create()->part_id, 'qty' => 3, 'out_date' => '2026-12-02'])->json('data.id');

        $this->putJson("/api/part-stock-outs/$id", ['part_id' => Part::factory()->create()->id, 'qty' => 3, 'out_date' => '2026-12-02'])->assertJsonValidationErrors('qty');
    }

    public function test_bad_stock_input_is_rejected(): void
    {
        $this->postJson('/api/part-stock-ins', ['part_id' => 9, 'qty' => 0, 'price' => -1, 'purchase_date' => 'x'])->assertJsonValidationErrors(['part_id', 'qty', 'price', 'purchase_date']);
        $this->postJson('/api/part-stock-outs', ['part_id' => 9, 'qty' => -3, 'out_date' => 'x'])->assertJsonValidationErrors(['part_id', 'qty', 'out_date']);
    }

    public function test_report_adds_up_all_entries_of_a_day(): void
    {
        $part = PartStockIn::factory()->create(['purchase_date' => '2026-11-30', 'qty' => 10])->part;
        PartStockIn::factory(2)->for($part)->create(['purchase_date' => '2026-12-05', 'qty' => 4]);
        $part->stockOuts()->createMany([['qty' => 1, 'out_date' => '2026-12-05'], ['qty' => 2, 'out_date' => '2026-12-05'], ['qty' => 3, 'out_date' => '2026-12-31'], ['qty' => 1, 'out_date' => '2027-01-01']]);

        $this->getJson("/api/parts/{$part->id}/stock-report?from=2026-12-01&to=2026-12-31")->assertOk()
            ->assertExactJson([
                'data' => [
                    ['date' => '2026-12-05', 'in' => 8, 'out' => 3, 'maintenance' => 0, 'balance' => 15],
                    ['date' => '2026-12-31', 'in' => 0, 'out' => 3, 'maintenance' => 0, 'balance' => 12],
                ],
                'summary' => ['part_id' => $part->id, 'part_name' => $part->name, 'from' => '2026-12-01', 'to' => '2026-12-31', 'opening' => 10, 'closing' => 12],
            ]);
    }
}
