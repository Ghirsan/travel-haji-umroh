<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Mitra = 'mitra';
    case Jamaah = 'jamaah';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Mitra => 'Mitra / Agen',
            self::Jamaah => 'Jamaah',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Admin => 'purple',
            self::Mitra => 'amber',
            self::Jamaah => 'emerald',
        };
    }
}
