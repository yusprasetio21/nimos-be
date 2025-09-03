<?php

declare(strict_types=1);

namespace App\Domains\Auth\Enums;

enum UserCategory: int
{
    case Organization = 1;
    case Personal = 2;

    public function toString(): string
    {
        return match ($this) {
            self::Organization => 'Organisasi',
            self::Personal => 'Mandiri',
        };
    }
}
