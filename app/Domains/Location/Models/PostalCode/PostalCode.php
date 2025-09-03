<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\PostalCode;

use App\Domains\Location\Models\Village\Village;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostalCode extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'postal_code',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function villages(): HasMany
    {
        return $this->hasMany(Village::class);
    }
}
