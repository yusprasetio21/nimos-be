<?php

declare(strict_types=1);

namespace App\Domains\Station\Values;

use JessArcher\CastableDataTransferObject\CastableDataTransferObject;
use JessArcher\CastableDataTransferObject\CastUsingJsonFlags;

#[CastUsingJsonFlags(encode: JSON_PRESERVE_ZERO_FRACTION)]
class Attribution extends CastableDataTransferObject
{
    public ?string $titleOfWork;

    public ?string $attributionUrl;

    public ?string $originatorOfWork;

    public ?string $sourceOfWorkUrl;
}
