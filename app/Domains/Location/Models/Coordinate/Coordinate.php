<?php

declare(strict_types=1);

namespace App\Domains\Location\Models\Coordinate;

use App\Domains\UnitType\Models\GeopositioningMethod\GeopositioningMethod;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use MStaack\LaravelPostgis\Eloquent\PostgisTrait;

class Coordinate extends Model
{
    use HasFactory,
        PostgisTrait,
        HasModifier,
        SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'geo_location',
        'elevation',
        'geopositioning_method_id',
        'from',
        'to',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'from' => 'date:Y-m-d',
        'to' => 'date:Y-m-d',
        'elevation' => 'float',
    ];

    /**
     * The attributes that should be cast to postgis fields.
     *
     * @var array<string>
     */
    protected $postgisFields = [
        'geo_location',
    ];

    /**
     * The attributes that should be cast to postgis types.
     *
     * @var array<string, array<string, mixed>>
     */
    protected $postgisTypes = [
        'geo_location' => [
            'geomtype' => 'GEOMETRY',
            'srid' => 27700,
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('order', function (Builder $builder) {
            $builder->orderBy('from', 'desc');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    /**
     * MorphTo $this
     *
     * @return MorphTo
     */
    public function coordinatable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get GeopositioningMethod
     *
     * @return BelongsTo
     */
    public function geopositioningMethod(): BelongsTo
    {
        return $this->belongsTo(GeopositioningMethod::class);
    }
}
