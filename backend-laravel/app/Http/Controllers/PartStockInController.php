<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartStockInRequest;
use App\Http\Resources\PartStockInResource;
use App\Models\PartStockIn;
use App\Services\PartStock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PartStockInController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly PartStock $stock) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate(['part_id' => ['nullable', 'integer']]);

        return PartStockInResource::collection(
            PartStockIn::with('part')
                ->where(array_filter($filters))
                ->latest('purchase_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(PartStockInRequest $request): PartStockInResource
    {
        return new PartStockInResource(PartStockIn::create($request->validated()));
    }

    public function show(PartStockIn $partStockIn): PartStockInResource
    {
        return new PartStockInResource($partStockIn);
    }

    public function update(PartStockInRequest $request, PartStockIn $partStockIn): PartStockInResource
    {
        // Correcting an old purchase can take away parts that were already used.
        $this->stock->change([$partStockIn->part_id], 'qty', fn () => $partStockIn->update($request->validated()));

        return new PartStockInResource($partStockIn);
    }

    public function destroy(PartStockIn $partStockIn): Response
    {
        $this->stock->change([$partStockIn->part_id], 'qty', fn () => $partStockIn->delete());

        return response()->noContent();
    }
}
