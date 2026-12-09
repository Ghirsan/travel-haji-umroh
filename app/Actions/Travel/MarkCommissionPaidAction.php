<?php

namespace App\Actions\Travel;

use App\Enums\CommissionStatus;
use App\Models\Commission;

class MarkCommissionPaidAction
{
    public function execute(Commission $commission, ?string $notes = null): Commission
    {
        if ($commission->status === CommissionStatus::Paid) {
            return $commission;
        }

        $commission->update([
            'status' => CommissionStatus::Paid,
            'paid_at' => now(),
            'notes' => $notes ?: $commission->notes,
        ]);

        return $commission->fresh() ?? $commission;
    }
}
