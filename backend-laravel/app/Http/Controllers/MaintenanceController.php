<?php

namespace App\Http\Controllers;

use App\Enums\MaintenanceStatus;
use App\Http\Requests\MaintenanceRequest;
use App\Http\Resources\MaintenanceResource;
use App\Models\Maintenance;
use App\Services\MaintenanceSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    private const PER_PAGE = 50;

    public function __construct(private readonly MaintenanceSchedule $schedule) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'vehicle_id' => ['nullable', 'integer'],
            'vendor_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(MaintenanceStatus::class)],
        ]);

        return MaintenanceResource::collection(
            Maintenance::with(MaintenanceResource::RELATIONS)
                ->withSum('payments', 'paid_amount')
                ->where(array_filter($filters))
                ->latest('start_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(MaintenanceRequest $request): MaintenanceResource
    {
        $maintenance = new Maintenance;
        $this->schedule->save($maintenance, $request->validated());

        return new MaintenanceResource($maintenance);
    }

    public function show(Maintenance $maintenance): MaintenanceResource
    {
        return new MaintenanceResource($maintenance);
    }

    public function update(MaintenanceRequest $request, Maintenance $maintenance): MaintenanceResource
    {
        $this->schedule->save($maintenance, $request->validated());

        return new MaintenanceResource($maintenance);
    }

    public function destroy(Maintenance $maintenance): Response
    {
        // Its part lines are deleted with it, which returns the parts to the stock.
        $maintenance->delete();

        return response()->noContent();
    }
}
