<?php

namespace App\Enums;

enum RoomType: string
{
    case Quad = 'quad';
    case Triple = 'triple';
    case Double = 'double';

    public function label(): string
    {
        return match ($this) {
            self::Quad => 'Quad (Sekamar Berempat)',
            self::Triple => 'Triple (Sekamar Bertiga)',
            self::Double => 'Double (Sekamar Berdua)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Quad => 'Quad',
            self::Triple => 'Triple',
            self::Double => 'Double',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Quad => 'zinc',
            self::Triple => 'blue',
            self::Double => 'amber',
        };
    }
}
