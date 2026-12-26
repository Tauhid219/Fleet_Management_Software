<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendorRequest;
use App\Http\Resources\VendorResource;
use App\Models\Vendor;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class VendorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return VendorResource::collection(Vendor::orderBy('name')->get());
    }

    public function store(VendorRequest $request): VendorResource
    {
        return new VendorResource(Vendor::create($request->validated()));
    }

    public function show(Vendor $vendor): VendorResource
    {
        return new VendorResource($vendor);
    }

    public function update(VendorRequest $request, Vendor $vendor): VendorResource
    {
        $vendor->update($request->validated());

        return new VendorResource($vendor);
    }

    public function destroy(Vendor $vendor): Response
    {
        $vendor->delete();

        return response()->noContent();
    }
}
