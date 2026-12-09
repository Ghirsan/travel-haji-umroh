<?php

namespace App\Enums;

enum DepartureStatus: string
{
    case Open = 'open';
    case AlmostFull = 'almost_full';
    case Full = 'full';
    case Departed = 'departed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Tersedia',
            self::AlmostFull => 'Hampir Penuh',
            self::Full => 'Penuh',
            self::Departed => 'Sudah Berangkat',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Open => 'emerald',
            self::AlmostFull => 'amber',
            self::Full => 'red',
            self::Departed => 'zinc',
        };
    }
}
