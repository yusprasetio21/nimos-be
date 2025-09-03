<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\Timezone;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timezone extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'abbr',
        'name',
        'gmt',
    ];
}
