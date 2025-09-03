<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\StationTopographyBathymetry;

use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\AltitudeDepth\AltitudeDepth;
use App\Domains\UnitType\Models\LocalTopography\LocalTopography;
use App\Domains\UnitType\Models\RelativeElevation\RelativeElevation;
use App\Domains\UnitType\Models\TopographicContext\TopographicContext;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationTopographyBathymetry extends Model
{
    use HasFactory,
        HasTimestamps,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'from',
        'to',
        'station_id',
        'local_topography_id',
        'relative_elevation_id',
        'altitude_depth_id',
        'topographic_context_id',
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
     * Get LocalTopography
     *
     * @return BelongsTo
     */
    public function localTopography(): BelongsTo
    {
        return $this->belongsTo(LocalTopography::class);
    }

    /**
     * Get RelativeElevation
     *
     * @return BelongsTo
     */
    public function relativeElevation(): BelongsTo
    {
        return $this->belongsTo(RelativeElevation::class);
    }

    /**
     * Get AltitudeDepth
     *
     * @return BelongsTo
     */
    public function altitudeDepth(): BelongsTo
    {
        return $this->belongsTo(AltitudeDepth::class);
    }

    public function topographicContext(): BelongsTo
    {
        return $this->belongsTo(TopographicContext::class);
    }
}
