<?php

namespace App\Enums;

enum PaymentType: string
{
    case Dp = 'dp';
    case Installment = 'installment';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::Dp => 'Uang Muka (DP)',
            self::Installment => 'Cicilan / Termin',
            self::Full => 'Pelunasan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Dp => 'blue',
            self::Installment => 'indigo',
            self::Full => 'emerald',
        };
    }
}
