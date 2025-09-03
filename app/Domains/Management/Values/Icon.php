<?php

declare(strict_types=1);

namespace App\Domains\Management\Values;

use JessArcher\CastableDataTransferObject\CastableDataTransferObject;

class Icon extends CastableDataTransferObject
{
    public string $name;

    public string $class;

    public string $style;

    public string $type;
}
