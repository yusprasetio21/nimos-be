<?php

declare(strict_types=1);

namespace App\Domains\Auth\Models\Permission;

use App\Domains\Management\Models\Menu\Menu;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}
