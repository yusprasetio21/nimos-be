<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\Manufacturer;

use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\UnitType\Models\InstrumentModel\InstrumentModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class Manufacturer extends Model
{
    use HasFactory,
        HasRelationships,
        HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'notation',
        'name',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name' => 'json',
        'description' => 'json',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'name',
        'description',
    ];

    /**
     * Relationships
     */

    /**
     * Get Collection of InstrumentModel
     *
     * @return BelongsToMany
     */
    public function instrumentModels(): BelongsToMany
    {
        return $this->belongsToMany(InstrumentModel::class, 'manufacture_model');
    }

    /**
     * Get Collection of Instrument
     *
     * @return HasMany
     */
    public function instruments(): HasMany
    {
        return $this->hasMany(Instrument::class);
    }

    /**
     * Get Collection of Deployment
     *
     * @return HasManyDeep
     */
    public function deployments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->instruments(),
            (new Instrument())->deployment()
        );
    }

    /**
     * Get Collection of Observation
     *
     * @return HasManyDeep
     */
    public function observations(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->deployments(),
            (new Deployment())->observation()
        );
    }

    /**
     * Get Collection of Station
     *
     * @return HasManyDeep
     */
    public function stations(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->observations(),
            (new Observation())->stations()
        );
    }
}
