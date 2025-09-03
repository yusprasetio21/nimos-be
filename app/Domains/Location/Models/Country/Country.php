<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\Country;

use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\ProgramType\ProgramType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'iso',
        'name',
        'nicename',
        'nicename_id',
        'iso3',
        'numcode',
        'phonecode',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    /**
     * Get Station
     *
     * @return BelongsToMany
     */
    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class);
    }

    /**
     * Get ProgramType
     *
     * @return HasMany
     */
    public function programTypes(): HasMany
    {
        return $this->hasMany(ProgramType::class);
    }
}
