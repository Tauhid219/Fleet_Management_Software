<?php

namespace App\Services;

use App\Models\Maintenance;
use App\Models\VendorPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Keeps the payments for a maintenance within its cost. See also MaintenanceSchedule. */
class VendorAccount
{
    /**
     * @param  array<string, mixed>  $data  validated input
     *
     * @throws ValidationException when more would be paid than the maintenance costs
     */
    public function save(VendorPayment $payment, array $data): void
    {
        DB::transaction(function () use ($payment, $data) {
            // Locks before plain reads; PartStock::lock() explains why.
            $maintenance = Maintenance::whereKey($data['maintenance_id'])->lockForUpdate()->firstOrFail();
            $payment->lockAndFill($data);

            $payment->vendor_id = $maintenance->vendor_id;
            $payment->save();

            if ($maintenance->due() < 0) {
                $left = number_format($maintenance->due() + (float) $payment->paid_amount, 2, '.', '');

                throw ValidationException::withMessages(['paid_amount' => "Only $left is left to pay for this maintenance."]);
            }
        });
    }
}
