<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ScheduleData extends Data
{
    public function __construct(
        public ?bool $isUsedForInternationalReporting,
        public ?int $reportingInterval,
        public ?PeriodOfReportingData $periodOfReporting,
        public ?string $diurnalBaseTime,
    ) {
    }
}
