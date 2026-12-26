<?php

namespace App\Http\Controllers;

use App\Http\Requests\FuelRequest;
use App\Http\Resources\FuelResource;
use App\Models\Fuel;
use App\Services\FuelLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class FuelController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly FuelLog $log) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'vehicle_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
        ]);

        return FuelResource::collection(
            Fuel::with(FuelResource::RELATIONS)
                ->where(array_filter($filters))
                ->latest('fill_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(FuelRequest $request): FuelResource
    {
        $fuel = new Fuel;
        $this->log->save($fuel, $request->validated());

        return new FuelResource($fuel);
    }

    public function show(Fuel $fuel): FuelResource
    {
        return new FuelResource($fuel);
    }

    public function update(FuelRequest $request, Fuel $fuel): FuelResource
    {
        $this->log->save($fuel, $request->validated());

        return new FuelResource($fuel);
    }

    public function destroy(Fuel $fuel): Response
    {
        $fuel->delete();

        return response()->noContent();
    }
}
