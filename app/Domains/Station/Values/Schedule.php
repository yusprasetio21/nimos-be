<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use JessArcher\CastableDataTransferObject\CastableDataTransferObject;
use JessArcher\CastableDataTransferObject\CastUsingJsonFlags;

#[CastUsingJsonFlags(encode: JSON_PRESERVE_ZERO_FRACTION)]
class Schedule extends CastableDataTransferObject
{
    public ?bool $isUsedForInternationalReporting;

    public ?int $reportingInteval;

    public ?PeriodOfReporting $periodOfReporting;

    public ?string $diurnalBaseTime;
}
