<?php

namespace App\Services;

use App\Models\Part;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Every change that can lower the stock of a part goes through here. */
class PartStock
{
    /**
     * Makes the change, and undoes it when a part would end up below zero.
     *
     * @param  list<int>  $partIds  parts whose stock may go down
     * @param  string  $field  input field that gets the error message
     *
     * @throws ValidationException when there is not enough stock
     */
    public function change(array $partIds, string $field, Closure $change): void
    {
        DB::transaction(function () use ($partIds, $field, $change) {
            $this->lock($partIds);
            $change();
            $this->assertNotNegative($partIds, $field);
        });
    }

    /**
     * Makes simultaneous changes to these parts wait for each other. Has to come
     * before the first plain read of the transaction: that read fixes what the
     * transaction can see, and it would miss the changes it has waited for.
     *
     * @param  list<int>  $partIds
     */
    public function lock(array $partIds): void
    {
        // Always in the same order, so that two requests cannot block each other.
        Part::whereKey($partIds)->orderBy('id')->lockForUpdate()->get('id');
    }

    /** @param  list<int>  $partIds */
    public function assertNotNegative(array $partIds, string $field): void
    {
        $short = Part::whereKey($partIds)->withStock()->get()
            ->filter(fn (Part $part) => $part->stock() < 0)
            ->map(fn (Part $part) => "Not enough {$part->name} in stock: ".-$part->stock().' short.');

        if ($short->isNotEmpty()) {
            throw ValidationException::withMessages([$field => $short->values()->all()]);
        }
    }
}
