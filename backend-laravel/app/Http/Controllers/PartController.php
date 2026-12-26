<?php

namespace App\Http\Controllers;

use App\Http\Requests\PartRequest;
use App\Http\Resources\PartResource;
use App\Models\Part;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PartController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PartResource::collection(Part::withStock()->orderBy('name')->get());
    }

    public function store(PartRequest $request): PartResource
    {
        return new PartResource(Part::create($request->validated()));
    }

    public function show(Part $part): PartResource
    {
        return new PartResource($part);
    }

    public function update(PartRequest $request, Part $part): PartResource
    {
        $part->update($request->validated());

        return new PartResource($part);
    }

    public function destroy(Part $part): Response
    {
        $part->delete();

        return response()->noContent();
    }
}
