<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\Province;

use App\Domains\Location\Models\Address\Address;
use App\Domains\Location\Models\City\City;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\PostalCode\PostalCode;
use App\Domains\Location\Models\Village\Village;
use App\Domains\Station\Models\Station\Station;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class Province extends Model
{
    use HasRelationships;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'name',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    /**
     * Get Collection of Village
     *
     * @return HasManyDeep
     */
    public function villages(): HasManyDeep
    {
        return $this->hasManyDeep(
            Village::class,
            [
                City::class,
                District::class,
            ]
        );
    }

    /**
     * Get Collection of Address
     *
     * @return HasManyDeep
     */
    public function addresses(): HasManyDeep
    {
        return $this->hasManyDeep(
            Address::class,
            [
                City::class,
                District::class,
                Village::class,
                PostalCode::class,
            ]
        );
    }

    /**
     * Get Collection of Station
     *
     * @return HasMany
     */
    public function stations(): HasMany
    {
        return $this->hasMany(Station::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    /**
     * Get the city's full name.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::title($value),
        );
    }
}
