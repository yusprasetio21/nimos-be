<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Data;

use App\Domains\UnitType\Models\UncertaintyEstimateProcedure\UncertaintyEstimateProcedure;
use Spatie\LaravelData\Data;

class UncertaintyEstimateProcedureData extends Data
{
    public function __construct(
        public ?int $id,
        public ?string $notation,
        public ?string $name,
        public ?string $description,
    ) {
    }

    public static function fromModel(UncertaintyEstimateProcedure $uncertaintyEstimateProcedure): self
    {
        return new self(
            $uncertaintyEstimateProcedure->id,
            $uncertaintyEstimateProcedure->notation,
            $uncertaintyEstimateProcedure->name,
            $uncertaintyEstimateProcedure->description
        );
    }
}
