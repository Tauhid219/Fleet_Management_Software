<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\IncomeExpenseRequest;
use App\Http\Resources\IncomeExpenseResource;
use App\Models\IncomeExpense;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class IncomeExpenseController extends Controller
{
    private const PER_PAGE = 50;

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'vehicle_id' => ['nullable', 'integer'],
            'type' => ['nullable', Rule::enum(TransactionType::class)],
        ]);

        return IncomeExpenseResource::collection(
            IncomeExpense::with(IncomeExpenseResource::RELATIONS)
                ->where(array_filter($filters))
                ->latest('trans_date')->latest('id')
                ->paginate(self::PER_PAGE)->withQueryString()
        );
    }

    public function store(IncomeExpenseRequest $request): IncomeExpenseResource
    {
        return new IncomeExpenseResource(IncomeExpense::create($request->validated()));
    }

    public function show(IncomeExpense $incomeExpense): IncomeExpenseResource
    {
        return new IncomeExpenseResource($incomeExpense);
    }

    public function update(IncomeExpenseRequest $request, IncomeExpense $incomeExpense): IncomeExpenseResource
    {
        $incomeExpense->update($request->validated());

        return new IncomeExpenseResource($incomeExpense);
    }

    public function destroy(IncomeExpense $incomeExpense): Response
    {
        $incomeExpense->delete();

        return response()->noContent();
    }
}
