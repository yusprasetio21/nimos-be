<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use App\Domains\UnitType\Data\UncertaintyEstimateProcedureData;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class SpecificationData extends Data
{
    public function __construct(
        public ?string $observableRange,
        public ?string $relativeUncertainty,
        public ?string $absoluteUncertainty,
        public ?string $driftPerUnitTime,
        public ?string $specificationUrl,
        public ?UncertaintyEstimateProcedureData $uncertaintyEvaluationProcedure,
    ) {
    }
}
