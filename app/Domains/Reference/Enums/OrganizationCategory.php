<?php

declare(strict_types=1);

namespace App\Domains\Reference\Enums;

enum OrganizationCategory: int
{
    case GovernmentalInsitution = 1;
    case BUMN = 2;
    case PrivateOrganization = 3;
    case Education = 4;
    case NGO = 5;
    case Personal = 97;

    public function getName(): string
    {
        return match ($this) {
            self::GovernmentalInsitution => 'Institusi Pemerintahan',
            self::BUMN => 'BUMN',
            self::PrivateOrganization => 'Perusahaan Swasta',
            self::Education => 'Lembaga Pendidikan',
            self::NGO => 'NGO',
            self::Personal => 'Mandiri',
        };
    }
}
