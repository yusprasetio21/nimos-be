<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Sampling;

use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Domains\UnitType\Models\SampleTreatment\SampleTreatment;
use App\Domains\UnitType\Models\SamplingProcedure\SamplingProcedure;
use App\Domains\UnitType\Models\SamplingStrategy\SamplingStrategy;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Sampling Model
 *
 * @property int $sampling_strategy_id
 * @property int $interval
 * @property int $interval_unit_id
 * @property int $period
 * @property int $period_unit
 * @property float $spatial_sampling_resolution
 * @property int $sampling_procedure_id
 * @property string $sampling_procedure_description
 * @property int $sample_treatment_id
 * @property int $created_by
 * @property int $updated_by
 */
class Sampling extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'sampling_strategy_id',
        'interval',
        'interval_unit_id',
        'period',
        'period_unit',
        'spatial_sampling_resolution',
        'sampling_procedure_id',
        'sampling_procedure_description',
        'sample_treatment_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
    ];

    // Relations
    /**
     * Get DataGeneration
     *
     * @return HasOne
     */
    public function dataGeneration(): HasOne
    {
        return $this->hasOne(DataGeneration::class);
    }

    /**
     * Get SamplingStrategy
     *
     * @return BelongsTo
     */
    public function samplingStrategy(): BelongsTo
    {
        return $this->belongsTo(SamplingStrategy::class);
    }

    /**
     * Get IntervalUnit
     *
     * @return BelongsTo
     */
    public function intervalUnit(): BelongsTo
    {
        return $this->belongsTo(IntervalUnit::class);
    }

    /**
     * Get IntervalUnit for period_unit
     *
     * @return BelongsTo
     */
    public function periodUnit(): BelongsTo
    {
        return $this->belongsTo(IntervalUnit::class, 'period_unit');
    }

    /**
     * Get SamplingProcedure
     *
     * @return BelongsTo
     */
    public function samplingProcedure(): BelongsTo
    {
        return $this->belongsTo(SamplingProcedure::class);
    }

    /**
     * Get SampleTreatment
     *
     * @return BelongsTo
     */
    public function sampleTreatment(): BelongsTo
    {
        return $this->belongsTo(SampleTreatment::class);
    }
}
