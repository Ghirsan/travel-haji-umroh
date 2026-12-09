<?php

namespace App\Enums;

enum CommissionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu DP',
            self::Approved => 'Siap Cair',
            self::Paid => 'Sudah Cair',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Pending => 'zinc',
            self::Approved => 'amber',
            self::Paid => 'emerald',
        };
    }
}
