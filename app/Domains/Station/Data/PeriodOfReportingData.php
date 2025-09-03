<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class PeriodOfReportingData extends Data
{
    public function __construct(
        public ?TimePeriodData $time,
        public ?DayPeriodData $day,
        public ?MonthPeriodData $month,
    ) {
    }
}
