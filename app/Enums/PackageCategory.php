<?php

namespace App\Enums;

enum PackageCategory: string
{
    case UmrohReguler = 'umroh_reguler';
    case UmrohPlus = 'umroh_plus';
    case HajiKhusus = 'haji_khusus';
    case HajiFuroda = 'haji_furoda';

    public function label(): string
    {
        return match ($this) {
            self::UmrohReguler => 'Umroh Reguler',
            self::UmrohPlus => 'Umroh Plus Wisata',
            self::HajiKhusus => 'Haji Khusus (ONH Plus)',
            self::HajiFuroda => 'Haji Furoda',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::UmrohReguler => 'emerald',
            self::UmrohPlus => 'blue',
            self::HajiKhusus => 'amber',
            self::HajiFuroda => 'purple',
        };
    }
}
