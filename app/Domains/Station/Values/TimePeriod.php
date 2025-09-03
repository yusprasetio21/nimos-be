<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use App\Domains\Station\Enums\TimeOfDay;
use JessArcher\CastableDataTransferObject\CastableDataTransferObject;

class TimePeriod extends CastableDataTransferObject
{
    public TimeOfDay|string|null $from;

    public TimeOfDay|string|null $to;
}
