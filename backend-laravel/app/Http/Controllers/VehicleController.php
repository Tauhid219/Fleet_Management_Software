<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use App\Services\RecordFiles;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VehicleController extends Controller
{
    private const FILE_FIELDS = ['photo', 'documents'];

    public function __construct(private readonly RecordFiles $files) {}

    public function index(): AnonymousResourceCollection
    {
        return VehicleResource::collection(Vehicle::with('vehicleType')->orderBy('name')->get());
    }

    public function store(VehicleRequest $request): VehicleResource
    {
        $vehicle = new Vehicle;
        $this->files->save($vehicle, $request->validated(), self::FILE_FIELDS);

        return new VehicleResource($vehicle->load('vehicleType'));
    }

    public function show(Vehicle $vehicle): VehicleResource
    {
        return new VehicleResource($vehicle->load('vehicleType'));
    }

    public function update(VehicleRequest $request, Vehicle $vehicle): VehicleResource
    {
        $this->files->save($vehicle, $request->validated(), self::FILE_FIELDS);

        return new VehicleResource($vehicle->load('vehicleType'));
    }

    public function destroy(Vehicle $vehicle): Response
    {
        $this->files->delete($vehicle, self::FILE_FIELDS);

        return response()->noContent();
    }
}
