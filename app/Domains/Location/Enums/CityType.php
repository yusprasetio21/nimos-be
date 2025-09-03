<?php

declare(strict_types=1);

namespace App\Domains\Location\Enums;

enum CityType: int
{
    case KABUPATEN = 1;
    case KOTA = 0;

    public function toString(): string
    {
        return match ($this) {
            self::KABUPATEN => 'KABUPATEN',
            self::KOTA => 'KOTA'
        };
    }
}
