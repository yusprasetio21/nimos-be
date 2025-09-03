<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\UnitType\Models\SurfaceRoughnessType\SurfaceRoughnessType;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StationSurfaceRoughnessType extends Model
{
    use HasFactory,
        HasModifier;

    protected $table = 'station_surface_roughness_type';

    protected $fillable = [
        'from',
        'station_id',
        'surface_roughness_type_id',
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
     * Get SurfaceRoughnessType
     *
     * @return BelongsTo
     */
    public function surfaceRoughnessType(): BelongsTo
    {
        return $this->belongsTo(SurfaceRoughnessType::class, 'surface_roughness_type_id');
    }
}
