<?php

declare(strict_types=1);

namespace App\Domains\Management\Enums;

enum MenuType: string
{
    case MenuItem = 'menu-item';
    case MenuGroup = 'menu-group';
    case Header = 'header';
    case Separator = 'separator';
}
