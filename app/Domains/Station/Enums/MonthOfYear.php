<?php

declare(strict_types=1);

namespace App\Domains\Station\Enums;

enum MonthOfYear: string
{
    case January = 'January';
    case February = 'February';
    case March = 'March';
    case April = 'April';
    case May = 'May';
    case June = 'June';
    case July = 'July';
    case August = 'August';
    case September = 'September';
    case October = 'October';
    case November = 'November';
    case December = 'December';

    public function getTranslation(): string
    {
        return match ($this) {
            self::January => 'Januari',
            self::February => 'Februari',
            self::March => 'Maret',
            self::April => 'April',
            self::May => 'Mei',
            self::June => 'Juni',
            self::July => 'Juli',
            self::August => 'Agustus',
            self::September => 'September',
            self::October => 'Oktober',
            self::November => 'November',
            self::December => 'Desember',
        };
    }
}
