<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportPeriodRequest;
use App\Models\Part;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

/** What came in and went out of the stock of one part, per day with any movement. */
class StockReportController extends Controller
{
    public function __invoke(ReportPeriodRequest $request, Part $part): JsonResponse
    {
        [$from, $to] = [$request->from()->format('Y-m-d'), $request->to()->format('Y-m-d')];
        $sources = [
            'in' => [$part->stockIns(), 'purchase_date'],
            'out' => [$part->stockOuts(), 'out_date'],
            'maintenance' => [$part->maintenanceParts(), 'used_on'],
        ];

        $days = [];
        foreach ($sources as $kind => [$query, $column]) {
            $sums = $query->whereDate($column, '<=', $to)->groupBy($column)->selectRaw("$column as day, sum(qty) as total")->toBase()->get();
            foreach ($sums as $sum) {
                $day = Carbon::parse($sum->day)->format('Y-m-d');
                $days[$day] ??= ['date' => $day, 'in' => 0, 'out' => 0, 'maintenance' => 0];
                $days[$day][$kind] = (int) $sum->total;
            }
        }
        ksort($days);

        $balance = $opening = 0;
        $rows = [];
        foreach ($days as $day => $row) {
            $balance += $row['in'] - $row['out'] - $row['maintenance'];
            if ($day < $from) {
                $opening = $balance;
            } else {
                $rows[] = $row + ['balance' => $balance];
            }
        }

        return response()->json([
            'data' => $rows,
            'summary' => ['part_id' => $part->id, 'part_name' => $part->name, 'from' => $from, 'to' => $to, 'opening' => $opening, 'closing' => $balance],
        ]);
    }
}
