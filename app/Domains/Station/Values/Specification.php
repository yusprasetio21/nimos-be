<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use App\Domains\UnitType\Models\UncertaintyEstimateProcedure\UncertaintyEstimateProcedure;
use JessArcher\CastableDataTransferObject\CastableDataTransferObject;
use JessArcher\CastableDataTransferObject\CastUsingJsonFlags;

#[CastUsingJsonFlags(encode: JSON_PRESERVE_ZERO_FRACTION)]
class Specification extends CastableDataTransferObject
{
    public ?string $observableRange;

    public ?string $relativeUncertainty;

    public ?string $absoluteUncertainty;

    public ?string $driftPerUnitTime;

    public ?string $specificationUrl;

    public ?UncertaintyEstimateProcedure $uncertaintyEvaluationProcedure;
}
