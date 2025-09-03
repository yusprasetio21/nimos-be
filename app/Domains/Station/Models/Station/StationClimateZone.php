<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\UnitType\Models\ClimateZone\ClimateZone;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationClimateZone extends Model
{
    use HasTimestamps,
        HasModifier;

    protected $fillable = [
        'from',
        'station_id',
        'climate_zone_id',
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
    ];

    /**
     * Get Station
     *
     * @return BelongsTo
     */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    /**
     * Get ClimateZone
     *
     * @return BelongsTo
     */
    public function climateZone(): BelongsTo
    {
        return $this->belongsTo(ClimateZone::class, 'climate_zone_id');
    }
}
