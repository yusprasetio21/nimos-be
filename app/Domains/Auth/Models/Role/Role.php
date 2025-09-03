<?php

declare(strict_types=1);

namespace App\Domains\Auth\Models\Role;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    /**
     * Scope a query to only include roles based on current user role.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  mixed  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfCurrentRole(Builder $query, $type): Builder
    {
        if ($type === 'superadmin') {
            return $query;
        }

        $query->whereNot('name', 'superadmin');

        if ($type === 'pic') {
            $query->where('name', 'station');
        }

        return $query;
    }
}
