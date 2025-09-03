<?php

declare(strict_types=1);

namespace App\Domains\Auth\Enums;

enum UserStatus: int
{
    case ApprovedInactive = 0;
    case ApprovedActivated = 1;
    case SoftDeleted = 2;

    public function getName(): string
    {
        return match ($this) {
            self::ApprovedInactive => 'Approved but Inactive',
            self::ApprovedActivated => 'Approved and Activated',
            self::SoftDeleted => 'Soft Deleted',
        };
    }
}
