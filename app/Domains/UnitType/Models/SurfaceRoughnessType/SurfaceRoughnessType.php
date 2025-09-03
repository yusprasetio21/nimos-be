<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\SurfaceRoughnessType;

use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\Station\StationSurfaceRoughnessType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class SurfaceRoughnessType extends Model
{
    use HasFactory,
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
     * Get Station
     *
     * @return BelongsToMany
     */
    public function surfaceRoughnessTypes(): BelongsToMany
    {
        return $this->belongsToMany(Station::class)->using(StationSurfaceRoughnessType::class);
    }
}
