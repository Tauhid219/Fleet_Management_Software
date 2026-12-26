<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverPaymentRequest;
use App\Http\Resources\DriverPaymentResource;
use App\Models\DriverPayment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DriverPaymentController extends Controller
{
    private const PER_PAGE = 50;

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate(['driver_id' => ['nullable', 'integer']]);

        return DriverPaymentResource::collection(
            DriverPayment::with('driver.user')
                ->when($filters['driver_id'] ?? null, fn ($query, $id) => $query->where('driver_id', $id))
                ->latest('trans_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(DriverPaymentRequest $request): DriverPaymentResource
    {
        return new DriverPaymentResource(DriverPayment::create($request->validated()));
    }

    public function show(DriverPayment $driverPayment): DriverPaymentResource
    {
        return new DriverPaymentResource($driverPayment);
    }

    public function update(DriverPaymentRequest $request, DriverPayment $driverPayment): DriverPaymentResource
    {
        $driverPayment->update($request->validated());

        return new DriverPaymentResource($driverPayment);
    }

    public function destroy(DriverPayment $driverPayment): Response
    {
        $driverPayment->delete();

        return response()->noContent();
    }
}
