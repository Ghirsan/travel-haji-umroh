<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PendingDp = 'pending_dp';
    case DpPaid = 'dp_paid';
    case PaidFull = 'paid_full';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingDp => 'Menunggu DP',
            self::DpPaid => 'DP Terverifikasi',
            self::PaidFull => 'Lunas',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PendingDp => 'amber',
            self::DpPaid => 'blue',
            self::PaidFull => 'emerald',
            self::Cancelled => 'red',
        };
    }
}
