<?php

declare(strict_types=1);

namespace App\Domains\Station\Models\Station;

use App\Domains\Auth\Models\User\User;
use App\Domains\Location\Models\Province\Province;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\StationAlias\StationAlias;
use App\Domains\Station\Models\StationPlatformEventLogbook\StationPlatformEventLogbook;
use App\Domains\Station\Models\StationPopulation\StationPopulation;
use App\Domains\Station\Models\StationSiteDescription\StationSiteDescription;
use App\Domains\Station\Models\StationSourceOfDisturbance\StationSourceOfDisturbance;
use App\Domains\Station\Models\StationSurfaceCover\StationSurfaceCover;
use App\Domains\Station\Models\StationTopographyBathymetry\StationTopographyBathymetry;
use App\Domains\Station\Models\Wigos\Wigos;
use App\Domains\UnitType\Models\Bibliography\Bibliography;
use App\Domains\UnitType\Models\StationLocalType\StationLocalType;
use App\Domains\UnitType\Models\StationType\StationType;
use App\Domains\UnitType\Models\UsageType\UsageType;
use App\Domains\UnitType\Models\WmoRegionType\WmoRegionType;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;

trait StationRelations
{
    // Relations
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'station_user')->withTimestamps();
    }

    public function stationLocalType(): BelongsTo
    {
        return $this->belongsTo(StationLocalType::class);
    }

    public function usageType(): BelongsTo
    {
        return $this->belongsTo(UsageType::class);
    }

    public function stationType(): BelongsTo
    {
        return $this->belongsTo(StationType::class);
    }

    public function stationUsages(): BelongsToMany
    {
        return $this->belongsToMany(
            Station::class,
            'station_usage',
            'station_id',
            'usage_id'
        )->withTimestamps();
    }

    public function usageStations(): BelongsToMany
    {
        return $this->belongsToMany(
            Station::class,
            'station_usage',
            'usage_id',
            'station_id'
        )->withTimestamps();
    }

    public function stationCoordinators(): BelongsToMany
    {
        return $this->belongsToMany(
            Station::class,
            'station_coordinator',
            'station_id',
            'coordinator_id'
        )->withTimestamps();
    }

    public function coordinatorStations(): BelongsToMany
    {
        return $this->belongsToMany(
            Station::class,
            'station_coordinator',
            'coordinator_id',
            'station_id'
        )->withTimestamps();
    }

    public function wmoRegionType(): BelongsTo
    {
        return $this->belongsTo(WmoRegionType::class);
    }

    public function stationAliases(): HasMany
    {
        return $this->hasMany(StationAlias::class);
    }

    public function stationClimateZones(): HasMany
    {
        return $this->hasMany(StationClimateZone::class);
    }

    public function climateZones(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationClimateZones(),
            (new StationClimateZone())->climateZone()
        );
    }

    public function stationCountries(): HasMany
    {
        return $this->hasMany(StationCountry::class);
    }

    public function countries(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationCountries(),
            (new StationCountry())->country()
        );
    }

    public function stationTimezones(): HasMany
    {
        return $this->hasMany(StationTimezone::class);
    }

    public function timezones(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationTimezones(),
            (new StationTimezone())->timezone()
        );
    }

    public function stationSurfaceRoughnessTypes(): HasMany
    {
        return $this->hasMany(StationSurfaceRoughnessType::class);
    }

    public function surfaceRoughnessTypes(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationSurfaceRoughnessTypes(),
            (new StationSurfaceRoughnessType())->surfaceRoughnessType()
        );
    }

    public function stationPlatformEventLogbooks(): HasMany
    {
        return $this->hasMany(StationPlatformEventLogbook::class);
    }

    public function stationPopulations(): HasMany
    {
        return $this->hasMany(StationPopulation::class);
    }

    public function stationSiteDescriptions(): HasMany
    {
        return $this->hasMany(StationSiteDescription::class);
    }

    public function stationSourceOfDisturbances(): HasMany
    {
        return $this->hasMany(StationSourceOfDisturbance::class);
    }

    public function stationSupervisingOrganizations(): HasMany
    {
        return $this->hasMany(StationSupervisingOrganization::class);
    }

    public function organizations(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->stationSupervisingOrganizations(),
            (new StationSupervisingOrganization())->organization()
        );
    }

    public function stationSurfaceCovers(): HasMany
    {
        return $this->hasMany(StationSurfaceCover::class);
    }

    public function stationTopographyBathymetries(): HasMany
    {
        return $this->hasMany(StationTopographyBathymetry::class);
    }

    public function observations(): BelongsToMany
    {
        return $this->belongsToMany(Observation::class);
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class);
    }

    public function programStatuses(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->programs(),
            (new Program())->programStatuses()
        );
    }

    public function deployments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->observations(),
            (new Observation())->deployments()
        );
    }

    public function activeDeployments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->observations(),
            (new Observation())->deployments()->active()
        );
    }

    public function instruments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->deployments(),
            (new Deployment())->instrument()
        );
    }

    public function activeInstruments(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations(
            $this->activeDeployments(),
            (new Deployment())->instrument()
        );
    }

    public function bibliographies(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                Bibliography::class,
                'station_bibliography'
            )
            ->withTimestamps();
    }

    public function wigos(): BelongsTo
    {
        return $this->belongsTo(Wigos::class);
    }
}
