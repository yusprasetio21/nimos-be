<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use App\Domains\Station\Enums\DayOfWeek;
use JessArcher\CastableDataTransferObject\CastableDataTransferObject;

class DayPeriod extends CastableDataTransferObject
{
    public DayOfWeek|string|null $from;

    public DayOfWeek|string|null $to;
}
