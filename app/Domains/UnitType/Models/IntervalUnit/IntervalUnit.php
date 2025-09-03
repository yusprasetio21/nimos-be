<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\IntervalUnit;

use App\Domains\Station\Models\Processing\Processing;
use App\Domains\Station\Models\Reporting\Reporting;
use App\Domains\Station\Models\Sampling\Sampling;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class IntervalUnit extends Model
{
    use HasFactory,
        HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'value',
        'description',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'description' => 'json',
    ];

    /**
     * The attributes that should are defined as translatable.
     *
     * @var array<string>
     */
    protected $translatable = [
        'description',
    ];

    // Relations
    /**
     * Get Collection of Reporting
     *
     * @return HasMany
     */
    public function timelinessUnits(): HasMany
    {
        return $this->hasMany(Reporting::class, 'timeliness_unit');
    }

    /**
     * Get Collection of Sampling
     *
     * @return HasMany
     */
    public function samplingIntervalUnits(): HasMany
    {
        return $this->hasMany(Sampling::class);
    }

    /**
     * Get Collection of Sampling
     *
     * @return HasMany
     */
    public function samplingPeriodUnits(): HasMany
    {
        return $this->hasMany(Sampling::class);
    }

    /**
     * Get Processing
     *
     * @return HasMany
     */
    public function processings(): HasMany
    {
        return $this->hasMany(Processing::class);
    }
}
