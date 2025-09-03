<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Reporting;

use App\Domains\Station\Data\AttributionData;
use App\Domains\Station\Data\ScheduleData;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\UnitType\Models\DataFormat\DataFormat;
use App\Domains\UnitType\Models\DataPolicy\DataPolicy;
use App\Domains\UnitType\Models\IntervalUnit\IntervalUnit;
use App\Domains\UnitType\Models\LevelOfData\LevelOfData;
use App\Domains\UnitType\Models\MeasurementUnit\MeasurementUnit;
use App\Domains\UnitType\Models\QualityFlagSystem\QualityFlagSystem;
use App\Domains\UnitType\Models\ReferenceTime\ReferenceTime;
use App\Domains\UnitType\Models\TimestampMeaning\TimestampMeaning;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reporting extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'schedule',
        'observation_count',
        'measurement_unit_id',
        'data_policy_id',
        'spatial_reporting_interval',
        'timeliness',
        'timeliness_unit',
        'numerical_resolution',
        'level_of_data_id',
        'data_format_id',
        'data_format_version',
        'reference_datum',
        'reference_time_id',
        'is_traceable',
        'quality_flag_system_id',
        'is_primary',
        'timestamp_meaning_id',
        'attribution',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'schedule' => ScheduleData::class,
        'attribution' => AttributionData::class,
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
     * Get MeasurementUnit
     *
     * @return BelongsTo
     */
    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(MeasurementUnit::class);
    }

    /**
     * Get DataPolicy
     *
     * @return BelongsTo
     */
    public function dataPolicy(): BelongsTo
    {
        return $this->belongsTo(DataPolicy::class);
    }

    /**
     * Get IntervalUnit
     *
     * @return BelongsTo
     */
    public function timelinessUnit(): BelongsTo
    {
        return $this->belongsTo(IntervalUnit::class, 'timeliness_unit');
    }

    /**
     * Get LevelOfData
     *
     * @return BelongsTo
     */
    public function levelOfData(): BelongsTo
    {
        return $this->belongsTo(LevelOfData::class);
    }

    /**
     * Get DataFormat
     *
     * @return BelongsTo
     */
    public function dataFormat(): BelongsTo
    {
        return $this->belongsTo(DataFormat::class);
    }

    /**
     * Get ReferenceTime
     *
     * @return BelongsTo
     */
    public function referenceTime(): BelongsTo
    {
        return $this->belongsTo(ReferenceTime::class);
    }

    /**
     * Get QualityFlagSystem
     *
     * @return BelongsTo
     */
    public function qualityFlagSystem(): BelongsTo
    {
        return $this->belongsTo(QualityFlagSystem::class);
    }

    /**
     * Get Timestamp Meaning
     *
     * @return BelongsTo
     */
    public function timestampMeaning(): BelongsTo
    {
        return $this->belongsTo(TimestampMeaning::class);
    }
}
