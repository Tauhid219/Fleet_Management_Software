<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/** @mixin Model */
trait LocksForChange
{
    /**
     * Fills in the input after locking the record and reading it again. Eloquent only
     * writes what differs from what it has read. With an outdated record, two changes at
     * the same moment would be saved as a mixture that neither request has checked.
     *
     * Call it inside a transaction, before the first plain read.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ModelNotFoundException when the record was deleted in the meantime
     */
    public function lockAndFill(array $data): void
    {
        if ($this->exists) {
            $this->setRawAttributes(static::whereKey($this->getKey())->lockForUpdate()->firstOrFail()->getAttributes(), true);
        }
        $this->fill($data);
    }
}
