<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartStockOutRequest;
use App\Http\Resources\PartStockOutResource;
use App\Models\PartStockOut;
use App\Services\PartStock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PartStockOutController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly PartStock $stock) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate(['part_id' => ['nullable', 'integer']]);

        return PartStockOutResource::collection(
            PartStockOut::with('part')
                ->where(array_filter($filters))
                ->latest('out_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(PartStockOutRequest $request): PartStockOutResource
    {
        $partStockOut = new PartStockOut($request->validated());
        $this->stock->change([$partStockOut->part_id], 'qty', fn () => $partStockOut->save());

        return new PartStockOutResource($partStockOut);
    }

    public function show(PartStockOut $partStockOut): PartStockOutResource
    {
        return new PartStockOutResource($partStockOut);
    }

    public function update(PartStockOutRequest $request, PartStockOut $partStockOut): PartStockOutResource
    {
        $partStockOut->fill($request->validated());
        $this->stock->change([$partStockOut->part_id], 'qty', fn () => $partStockOut->save());

        return new PartStockOutResource($partStockOut);
    }

    public function destroy(PartStockOut $partStockOut): Response
    {
        $partStockOut->delete();

        return response()->noContent();
    }
}
