<?php

declare(strict_types=1);

namespace App\Support\Types;

use App\Support\Facades\DataHelper;
use Carbon\Exceptions\InvalidTypeException;
use InvalidArgumentException;

final class Id
{
    public function __construct(
        public readonly int $id
    ) {
        if ($id < 1) {
            throw new InvalidArgumentException();
        }

        if (! DataHelper::isInteger($id)) {
            throw new InvalidTypeException();
        }
    }

    final public function fromString(string $input): Id
    {
        return new self(intval($input));
    }
}
