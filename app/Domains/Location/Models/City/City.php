<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\City;

use App\Domains\Location\Enums\CityType;
use App\Domains\Location\Models\District\District;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Location\Models\Village\Village;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

/**
 * App\Domains\Location\Models\City\City
 *
 * @property int $id
 * @property string $name
 * @property Province $province
 * @property CityType $is_regency
 * @property bool $is_administrative
 */
class City extends Model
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
        'province_id',
        'is_regency',
        'is_administrative',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_regency' => CityType::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }

    public function villages(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->districts(),
            (new District())->villages()
        );
    }

    public function addresses(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->villages(),
            (new Village())->addresses()
        );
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
            get: fn ($value) => Str::title($this->is_regency->toString().' '.$this->is_administrative.$value),
        );
    }

    /**
     * Get the city's administrative status.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function isAdministrative(): Attribute
    {
        return Attribute::make(
            get: fn (bool $value) => $value ? 'ADMINISTRATIF ' : '',
        );
    }
}
