<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Instrument;

use App\Domains\Location\Traits\Coordinatable;
use App\Domains\Station\Data\SpecificationData;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\MaintenanceLogbook\MaintenanceLogbook;
use App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency;
use App\Domains\Station\Models\QualityAssuranceLogbook\QualityAssuranceLogbook;
use App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency;
use App\Domains\UnitType\Models\InstrumentModel\InstrumentModel;
use App\Domains\UnitType\Models\Manufacturer\Manufacturer;
use App\Domains\UnitType\Models\ObservingMethod\ObservingMethod;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Instrument Model
 *
 * @property int $deployment_id
 * @property int $manufacturer_id
 * @property int $instrument_model_id
 * @property string $serial_number
 * @property int $observing_method_id
 * @property string $method_details
 * @property string $method_comments
 * @property string $firmware_version
 * @property SpecificationData $specifications
 * @property string $comments
 */
class Instrument extends Model
{
    use Coordinatable,
        HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'deployment_id',
        'manufacturer_id',
        'instrument_model_id',
        'serial_number',
        'observing_method_id',
        'method_details',
        'method_comments',
        'firmware_version',
        'specifications',
        'comments',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'specifications' => SpecificationData::class,
    ];

    // Relations
    /**
     * Get Deployment
     *
     * @return BelongsTo
     */
    public function deployment(): BelongsTo
    {
        return $this->belongsTo(Deployment::class);
    }

    /**
     * Get Manufacturer
     *
     * @return BelongsTo
     */
    public function manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class);
    }

    /**
     * Get InstrumentModel
     *
     * @return BelongsTo
     */
    public function instrumentModel(): BelongsTo
    {
        return $this->belongsTo(InstrumentModel::class);
    }

    /**
     * Get Observing Method
     *
     * @return BelongsTo
     */
    public function observingMethod(): BelongsTo
    {
        return $this->belongsTo(ObservingMethod::class);
    }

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

    /**
     * Get QualityAssuranceLogbook
     *
     * @return HasMany
     */
    public function qualityAssuranceLogbooks(): HasMany
    {
        return $this->hasMany(QualityAssuranceLogbook::class);
    }

    /**
     * Get MaintenanceLogbook
     *
     * @return HasMany
     */
    public function maintenanceLogbooks(): HasMany
    {
        return $this->hasMany(MaintenanceLogbook::class);
    }

    /**
     * Pivot of OperatingStatus
     *
     * @return BelongsToMany
     */
    public function operatingStatuses(): BelongsToMany
    {
        return $this->belongsToMany(
            OperatingStatus::class,
            'instrument_operating_status',
            'instrument_id',
            'operating_status_id',
        )->withPivot([
            'id',
            'from',
            'to',
        ])->withTimestamps();
    }
}
