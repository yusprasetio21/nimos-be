<?php

declare(strict_types=1);

namespace App\Domains\UnitType\Models\FrequencyType;

use App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency;
use App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class FrequencyType extends Model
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

    // Relations
    /**
     * Get ObservationPolarizationFrequency[]
     *
     * @return HasMany
     */
    public function observationPolarizationFrequencies(): HasMany
    {
        return $this->hasMany(ObservationPolarizationFrequency::class);
    }

    /**
     * Get TelecommunicationFrequency[]
     *
     * @return HasMany
     */
    public function telecommunicationFrequencies(): HasMany
    {
        return $this->hasMany(TelecommunicationFrequency::class);
    }
}
