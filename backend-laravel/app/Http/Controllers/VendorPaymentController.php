<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendorPaymentRequest;
use App\Http\Resources\VendorPaymentResource;
use App\Models\VendorPayment;
use App\Services\VendorAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VendorPaymentController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly VendorAccount $account) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'maintenance_id' => ['nullable', 'integer'],
            'vendor_id' => ['nullable', 'integer'],
        ]);

        return VendorPaymentResource::collection(
            VendorPayment::with(VendorPaymentResource::RELATIONS)
                ->where(array_filter($filters))
                ->latest('payment_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(VendorPaymentRequest $request): VendorPaymentResource
    {
        $vendorPayment = new VendorPayment;
        $this->account->save($vendorPayment, $request->validated());

        return new VendorPaymentResource($vendorPayment);
    }

    public function show(VendorPayment $vendorPayment): VendorPaymentResource
    {
        return new VendorPaymentResource($vendorPayment);
    }

    public function update(VendorPaymentRequest $request, VendorPayment $vendorPayment): VendorPaymentResource
    {
        $this->account->save($vendorPayment, $request->validated());

        return new VendorPaymentResource($vendorPayment);
    }

    public function destroy(VendorPayment $vendorPayment): Response
    {
        $vendorPayment->delete();

        return response()->noContent();
    }
}
