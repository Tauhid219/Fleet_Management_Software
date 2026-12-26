<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleTypeRequest;
use App\Http\Resources\VehicleTypeResource;
use App\Models\VehicleType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VehicleTypeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return VehicleTypeResource::collection(VehicleType::orderBy('title')->get());
    }

    public function store(VehicleTypeRequest $request): VehicleTypeResource
    {
        return new VehicleTypeResource(VehicleType::create($request->validated()));
    }

    public function show(VehicleType $vehicleType): VehicleTypeResource
    {
        return new VehicleTypeResource($vehicleType);
    }

    public function update(VehicleTypeRequest $request, VehicleType $vehicleType): VehicleTypeResource
    {
        $vehicleType->update($request->validated());

        return new VehicleTypeResource($vehicleType);
    }

    public function destroy(VehicleType $vehicleType): Response
    {
        $vehicleType->delete();

        return response()->noContent();
    }
}
