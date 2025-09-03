<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\QualityAssuranceLogbook;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\UnitType\Models\ControlLocation\ControlLocation;
use App\Domains\UnitType\Models\ControlStandard\ControlStandard;
use App\Domains\UnitType\Models\InstrumentControlResult\InstrumentControlResult;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityAssuranceLogbook extends Model
{
    use HasFactory,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'instrument_id',
        'control_location_id',
        'activity_date',
        'control_standard_id',
        'standard_name',
        'standard_serial_number',
        'instrument_control_result_id',
        'author',
        'documentation_url',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'activity_date' => 'date:Y-m-d',
    ];

    // Relations
    /**
     * Get Instrument
     *
     * @return BelongsTo
     */
    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class);
    }

    /**
     * Get ControlLocation
     *
     * @return BelongsTo
     */
    public function controlLocation(): BelongsTo
    {
        return $this->belongsTo(ControlLocation::class);
    }

    /**
     * Get ControlStandard
     *
     * @return BelongsTo
     */
    public function controlStandard(): BelongsTo
    {
        return $this->belongsTo(ControlStandard::class);
    }

    /**
     * Get InstrumentControlResult
     *
     * @return BelongsTo
     */
    public function instrumentControlResult(): BelongsTo
    {
        return $this->belongsTo(InstrumentControlResult::class);
    }
}
