<?php

declare(strict_types=1);

namespace App\Domains\Station\Data;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\Validation\Url;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class AttributionData extends Data
{
    public function __construct(
        public ?string $titleOfWork,
        #[Url]
        public ?string $attributionUrl,
        public ?string $originatorOfWork,
        #[Url]
        public ?string $sourceWorkUrl,
    ) {
    }
}
