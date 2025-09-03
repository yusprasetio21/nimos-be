<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\FrequencyUnit;

use App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency;
use App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class FrequencyUnit extends Model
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
     * Get ObservationPolarizationFrequency[]
     *
     * @return HasMany
     */
    public function obfFrequencyUnit(): HasMany
    {
        return $this->hasMany(ObservationPolarizationFrequency::class, 'frequency_unit');
    }

    /**
     * Get ObservationPolarizationFrequency[]
     *
     * @return HasMany
     */
    public function obfBandwidthUnit(): HasMany
    {
        return $this->hasMany(ObservationPolarizationFrequency::class, 'bandwidth_unit');
    }

    /**
     * Get TelecommunicationFrequency[]
     *
     * @return HasMany
     */
    public function tfFrequencyUnit(): HasMany
    {
        return $this->hasMany(TelecommunicationFrequency::class, 'frequency_unit');
    }

    /**
     * Get TelecommunicationFrequency[]
     *
     * @return HasMany
     */
    public function tfBandwidthUnit(): HasMany
    {
        return $this->hasMany(TelecommunicationFrequency::class, 'bandwidth_unit');
    }
}
