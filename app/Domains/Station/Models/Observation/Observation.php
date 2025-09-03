<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Observation;

use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\Geometry\Geometry;
use App\Domains\UnitType\Models\ObservedVariable\ObservedVariable;
use App\Domains\UnitType\Models\ObservingMethod\ObservingMethod;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class Observation extends Model
{
    use HasFactory,
        HasRelationships,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @return string[]
     */
    protected $fillable = [
        'observed_since',
        'observing_until',
        'observed_variable_id',
        'geometry_id',
        'observing_method_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'observed_since' => 'date:Y-m-d',
        'observing_until' => 'date:Y-m-d',
    ];

    // Relations
    /**
     * Get Station
     *
     * @return BelongsTo
     */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    /**
     * Get ObservedVariable
     *
     * @return BelongsTo
     */
    public function observedVariable(): BelongsTo
    {
        return $this->belongsTo(ObservedVariable::class);
    }

    /**
     * Get ObservingMethod
     *
     * @return BelongsTo
     */
    public function observingMethod(): BelongsTo
    {
        return $this->belongsTo(ObservingMethod::class);
    }

    /**
     * Get Collection of Station
     *
     * @return BelongsToMany
     */
    public function stations(): BelongsToMany
    {
        return $this->belongsToMany(Station::class);
    }

    /**
     * Get Collection of Program
     *
     * @return BelongsToMany
     */
    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }

    /**
     * Get Geometry
     *
     * @return BelongsTo
     */
    public function geometry(): BelongsTo
    {
        return $this->belongsTo(Geometry::class);
    }

    /**
     * Get Deployment
     *
     * @return HasMany
     */
    public function deployments(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }
}
