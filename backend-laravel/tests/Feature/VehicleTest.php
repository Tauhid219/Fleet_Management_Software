<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class VehicleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Sanctum::actingAs(User::factory()->create());
    }

    private function input(array $overrides = []): array
    {
        return [...Vehicle::factory()->raw(['vehicle_type_id' => VehicleType::factory()->create()->id]), ...$overrides];
    }

    public function test_vehicle_types_can_be_managed(): void
    {
        $id = $this->postJson('/api/vehicle-types', ['title' => 'Truck'])->assertCreated()->json('data.id');
        $this->putJson("/api/vehicle-types/$id", ['title' => 'Truck'])->assertOk();
        $this->putJson("/api/vehicle-types/$id", ['title' => 'Bus'])->assertOk();
        $this->getJson('/api/vehicle-types')->assertExactJson(['data' => [['id' => $id, 'title' => 'Bus']]]);
        $this->getJson("/api/vehicle-types/$id")->assertJsonPath('data.title', 'Bus');
        $this->postJson('/api/vehicle-types', ['title' => 'Bus'])->assertJsonValidationErrors('title');
        $this->deleteJson("/api/vehicle-types/$id")->assertNoContent();
        $this->getJson("/api/vehicle-types/$id")->assertNotFound();
    }

    public function test_vehicle_is_created_with_files(): void
    {
        $input = $this->input();

        $this->postJson('/api/vehicles', [...$input,
            'photo' => UploadedFile::fake()->image('car.jpg'),
            'documents' => UploadedFile::fake()->create('papers.pdf', 100, 'application/pdf'),
        ])->assertCreated()
            ->assertJsonPath('data.expire_date', '2030-01-31')
            ->assertJsonPath('data.vehicle_type.id', $input['vehicle_type_id'])
            ->assertJsonMissingPath('data.photo');

        $vehicle = Vehicle::sole();
        Storage::assertExists([$vehicle->photo, $vehicle->documents]);
    }

    public function test_files_are_optional_and_the_other_fields_are_not(): void
    {
        $this->postJson('/api/vehicles', $this->input())->assertCreated()->assertJsonPath('data.photo_url', null);
        $this->postJson('/api/vehicles')->assertJsonValidationErrors(array_keys($this->input()));
    }

    public function test_bad_input_is_rejected(): void
    {
        $other = Vehicle::factory()->create();
        // A real file: a fake one derives its type from the name instead of the content.
        $path = tempnam(sys_get_temp_dir(), 'test');
        file_put_contents($path, '<?php echo 1;');
        $script = new UploadedFile($path, 'car.jpg', 'image/jpeg', test: true);

        $this->postJson('/api/vehicles', $this->input([
            'vehicle_type_id' => 999,
            'registration_no' => $other->registration_no,
            'chassis_no' => $other->chassis_no,
            'expire_date' => '2030-31-01',
            'photo' => $script,
            'documents' => UploadedFile::fake()->create('papers.pdf', 2049, 'application/pdf'),
        ]))->assertJsonValidationErrors(['vehicle_type_id', 'registration_no', 'chassis_no', 'expire_date', 'photo', 'documents']);

        $this->assertSame([], Storage::allFiles());
    }

    public function test_update_keeps_a_file_unless_a_new_one_is_sent(): void
    {
        $input = $this->input();
        $id = $this->postJson('/api/vehicles', [...$input, 'photo' => UploadedFile::fake()->image('a.jpg')])->json('data.id');
        $old = Vehicle::find($id)->photo;

        $this->putJson("/api/vehicles/$id", [...$input, 'color' => 'Red', 'photo' => null])->assertOk()->assertJsonPath('data.color', 'Red');
        $this->assertSame($old, Vehicle::find($id)->photo);

        $this->post("/api/vehicles/$id", [...$input, '_method' => 'PUT', 'photo' => UploadedFile::fake()->image('b.jpg')])->assertOk();
        $new = Vehicle::find($id)->photo;
        $this->assertNotSame($old, $new);
        $this->assertSame([$new], Storage::allFiles());
    }

    public function test_multipart_form_gives_the_same_types_as_json(): void
    {
        $input = $this->input();

        $this->post('/api/vehicles', array_map(strval(...), $input))->assertCreated()
            ->assertJsonPath('data.vehicle_type_id', $input['vehicle_type_id']);
    }

    public function test_file_dropped_by_php_gets_a_clear_message(): void
    {
        $dropped = new UploadedFile('', 'car.jpg', error: UPLOAD_ERR_INI_SIZE);

        $this->postJson('/api/vehicles', $this->input(['photo' => $dropped]))
            ->assertJsonValidationErrors(['photo' => 'at most 2 MB']);
    }

    public function test_deleting_a_vehicle_deletes_its_files(): void
    {
        $id = $this->postJson('/api/vehicles', $this->input(['photo' => UploadedFile::fake()->image('a.jpg')]))->json('data.id');

        $this->deleteJson("/api/vehicles/$id")->assertNoContent();

        $this->assertModelMissing((new Vehicle)->forceFill(['id' => $id]));
        $this->assertSame([], Storage::allFiles());
    }

    public function test_records_in_use_answer_409_and_keep_their_files(): void
    {
        $this->seed();
        $path = UploadedFile::fake()->image('a.jpg')->store('vehicles');
        Vehicle::find(1)->update(['photo' => $path]);

        $this->deleteJson('/api/vehicles/1')->assertConflict()->assertJson(['message' => 'This record is in use and cannot be deleted.']);
        $this->deleteJson('/api/vehicle-types/1')->assertConflict();
        Storage::assertExists($path);
    }
}
