<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\TelecommunicationFrequency;

use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\UnitType\Models\FrequencyType\FrequencyType;
use App\Domains\UnitType\Models\FrequencyUnit\FrequencyUnit;
use App\Support\Traits\HasModifier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelecommunicationFrequency extends Model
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
        'frequency_type_id',
        'frequency',
        'frequency_unit_id',
        'bandwidth',
        'bandwidth_unit_id',
        'created_by',
        'updated_by',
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
     * Get FrequencyType
     *
     * @return BelongsTo
     */
    public function frequencyType(): BelongsTo
    {
        return $this->belongsTo(FrequencyType::class);
    }

    /**
     * Get FrequencyUnit
     *
     * @return BelongsTo
     */
    public function frequencyUnit(): BelongsTo
    {
        return $this->belongsTo(FrequencyUnit::class);
    }

    /**
     * Get FrequencyUnit
     *
     * @return BelongsTo
     */
    public function bandwidthUnit(): BelongsTo
    {
        return $this->belongsTo(FrequencyUnit::class);
    }
}
