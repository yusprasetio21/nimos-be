<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use App\Domains\Station\Enums\MonthOfYear;
use JessArcher\CastableDataTransferObject\CastableDataTransferObject;

class MonthPeriod extends CastableDataTransferObject
{
    public MonthOfYear|string|null $from;

    public MonthOfYear|string|null $to;
}
