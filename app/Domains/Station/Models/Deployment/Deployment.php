<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Deployment;

use App\Domains\Auth\Models\User\User;
use App\Domains\Reference\Models\Organization\Organization;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\Station\Models\DataUrl\DataUrl;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\UnitType\Models\ApplicationArea\ApplicationArea;
use App\Domains\UnitType\Models\DataCentre\DataCentre;
use App\Domains\UnitType\Models\DataCommunicationMethod\DataCommunicationMethod;
use App\Domains\UnitType\Models\Exposure\Exposure;
use App\Domains\UnitType\Models\ReferenceSurfaceType\ReferenceSurfaceType;
use App\Domains\UnitType\Models\Representativeness\Representativeness;
use App\Domains\UnitType\Models\SourceOfObservation\SourceOfObservation;
use App\Support\Traits\HasModifier;
use Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Deployment extends Model implements HasMedia
{
    use HasFactory,
        InteractsWithMedia,
        HasModifier;

    /**
     * The attributes that are mass assignable
     *
     * @var string[]
     */
    protected $fillable = [
        'from',
        'to',
        'observation_id',
        'source_of_observation_id',
        'distance',
        'reference_surface_type_id',
        'exposure_id',
        'configuration',
        'representativeness_id',
        'measurement_leader',
        'organization_id',
        'is_near_real_time',
        'near_real_time_url',
        'data_centre_id',
        'data_communication_method_id',
        'qaqc_schedule',
        'maintenance_schedule',
        'is_certified_observation',
        'comments',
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
        'to' => 'date:Y-m-d',
        'is_near_real_time' => 'bool',
        'is_certified_observation' => 'bool',
    ];

    // Accessors
    public function deploymentPhotos(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->getMedia('deployment_photos')->all(),
        );
    }

    // Scopes
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('to');
    }

    // Relations
    public function registerMediaCollection(): void
    {
        $this->addMediaCollection('deployment_photos');
        /**
         * Custom properties:
         * - caption string
         * - date_taken datetime
         * - direction_of_view_id int ref:direction_of_views
         * - angle_of_view int ref:angle_of_views
         * - owner string
         * - created_by int ref:users
         * - updated_by int ref:users
         */
    }

    public function observation(): BelongsTo
    {
        return $this->belongsTo(Observation::class);
    }

    public function sourceOfObservation(): BelongsTo
    {
        return $this->belongsTo(SourceOfObservation::class);
    }

    public function referenceSurfaceType(): BelongsTo
    {
        return $this->belongsTo(ReferenceSurfaceType::class);
    }

    public function exposure(): BelongsTo
    {
        return $this->belongsTo(Exposure::class);
    }

    public function representativeness(): BelongsTo
    {
        return $this->belongsTo(Representativeness::class);
    }

    public function measurementLeader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'measurement_leader');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function dataCentre(): BelongsTo
    {
        return $this->belongsTo(DataCentre::class);
    }

    public function dataCommunicationMethod(): BelongsTo
    {
        return $this->belongsTo(DataCommunicationMethod::class);
    }

    public function dataUrls(): HasMany
    {
        return $this->hasMany(DataUrl::class);
    }

    public function applicationAreas(): BelongsToMany
    {
        return $this->belongsToMany(
            ApplicationArea::class,
            'deployment_application_area',
            'deployment_id',
            'application_area_id'
        )->withTimestamps();
    }

    public function instrument(): HasOne
    {
        return $this->hasOne(Instrument::class);
    }

    public function dataGenerations(): HasMany
    {
        return $this->hasMany(DataGeneration::class);
    }
}
