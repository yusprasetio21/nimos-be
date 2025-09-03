<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\StationSurfaceCover;

use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\SurfaceCoverClassification\SurfaceCoverClassification;
use App\Domains\UnitType\Models\SurfaceCoverType\SurfaceCoverType;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationSurfaceCover extends Model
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
        'surface_cover_classification_id',
        'surface_cover_type_id',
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
     * Get SurfaceCoverClassification
     *
     * @return BelongsTo
     */
    public function surfaceCoverClassification(): BelongsTo
    {
        return $this->belongsTo(SurfaceCoverClassification::class);
    }

    /**
     * Get SurfaceCoverType
     *
     * @return BelongsTo
     */
    public function surfaceCoverType(): BelongsTo
    {
        return $this->belongsTo(SurfaceCoverType::class);
    }
}
