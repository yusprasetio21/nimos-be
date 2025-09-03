<?php

declare(strict_types=1);

namespace App\Domains\Auth\Models\User;

use Illuminate\Database\Query\Builder;

trait UserScope
{
    public function scopeEmail(Builder $query, string $email): Builder
    {
        return $query->where('email', $email);
    }
}
