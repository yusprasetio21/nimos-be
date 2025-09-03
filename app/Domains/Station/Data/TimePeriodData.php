<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use App\Domains\Station\Enums\TimeOfDay;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class TimePeriodData extends Data
{
    public function __construct(
        #[WithCast(EnumCast::class)]
        public ?TimeOfDay $from,
        #[WithCast(EnumCast::class)]
        public ?TimeOfDay $to,
    ) {
    }
}
