<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Management\Models\ParameterText\ParameterText;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\Station\Station;
use App\Domains\UnitType\Models\Exposure\Exposure;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class StationStatisticService
{
    public function getAppendedFilled(Station $currentStation): Collection
    {
        $station = Station::find($currentStation->id);

        return collect($this->getParameterTexts()->toArray())->map(function ($item) use ($station) {
            switch ($item['classname']) {
                case 'Station':
                    return collect($item)->merge([
                        'filled' => $station->{$item['column_name']} instanceof \Illuminate\Database\Eloquent\Collection ?
                            ! empty($station->{$item['column_name']}->all()) :
                            ! empty($station->{$item['column_name']}),
                    ])->all();
                default:
                    $class = Str::camel(Str::pluralStudly($item['classname']));

                    return collect($item)->merge([
                        'filled' => $station->{$class} instanceof \Illuminate\Database\Eloquent\Collection ?
                            ! empty($station->{$class}->all()) :
                            ! empty($station->{$class}),
                    ])->all();
            }
        })->filter();
    }

    public function calculateProgress(Station $station): float
    {
        // Calculate Station progress
        $stationParameters = $this->getStationParameters()->mapToGroups(fn ($item, $key) => [$item['classname'] => $item['column_name']]);
        $stationFillableCount = $stationParameters->map(function ($item, $key) use ($station) {
            switch($key) {
                case 'Station':
                    return $item->map(function ($i) use ($station) {
                        return $station->{$i};
                    })->count();
                case 'Coordinate':
                    $coordinate = $station->coordinate;

                    return empty($coordinate) ? 0 : $item->map(function ($i) use ($coordinate) {
                        return $coordinate->{$i};
                    })->count();
                case 'StationCountry':
                    $stationCountry = $station->stationCountries()->first();

                    return empty($stationCountry) ? 0 : $item->map(function ($i) use ($stationCountry) {
                        return $stationCountry->{$i};
                    })->count();
                case 'StationTimezone':
                    $stationTimezone = $station->stationTimezones()->first();

                    return empty($stationTimezone) ? 0 : $item->map(function ($i) use ($stationTimezone) {
                        return $stationTimezone->{$i};
                    })->count();
                case 'StationSupervisingOrganization':
                    $stationSupervisingOrganization = $station->stationSupervisingOrganizations()->first();

                    return empty($stationSupervisingOrganization) ? 0 : $item->map(function ($i) use ($stationSupervisingOrganization) {
                        return $stationSupervisingOrganization->{$i};
                    })->count();
                case 'StationTopographyBathymetry':
                    $stationTopographyBathymetry = $station->stationTopographyBathymetries()->first();

                    return empty($stationTopographyBathymetry) ? 0 : $item->map(function ($i) use ($stationTopographyBathymetry) {
                        return $stationTopographyBathymetry->{$i};
                    })->count();
            }
        })->flatten()->sum();
        $stationFilledCount = $stationParameters->map(function ($item, $key) use ($station) {
            switch($key) {
                case 'Station':
                    return $item->map(function ($i) use ($station) {
                        return $station->{$i};
                    })->filter()->count();
                case 'Coordinate':
                    $coordinate = $station->coordinate;

                    return empty($coordinate) ? $item->count() : $item->map(function ($i) use ($coordinate) {
                        return $coordinate->{$i};
                    })->filter()->count();
                case 'StationCountry':
                    $stationCountry = $station->stationCountries()->first();

                    return empty($stationCountry) ? $item->count() : $item->map(function ($i) use ($stationCountry) {
                        return $stationCountry->{$i};
                    })->filter()->count();
                case 'StationTimezone':
                    $stationTimezone = $station->stationTimezones()->first();

                    return empty($stationTimezone) ? $item->count() : $item->map(function ($i) use ($stationTimezone) {
                        return $stationTimezone->{$i};
                    })->filter()->count();
                case 'StationSupervisingOrganization':
                    $stationSupervisingOrganization = $station->stationSupervisingOrganizations()->first();

                    return empty($stationSupervisingOrganization) ? $item->count() : $item->map(function ($i) use ($stationSupervisingOrganization) {
                        return $stationSupervisingOrganization->{$i};
                    })->filter()->count();
                case 'StationTopographyBathymetry':
                    $stationTopographyBathymetry = $station->stationTopographyBathymetries()->first();

                    return empty($stationTopographyBathymetry) ? $item->count() : $item->map(function ($i) use ($stationTopographyBathymetry) {
                        return $stationTopographyBathymetry->{$i};
                    })->filter()->count();
            }
        })->flatten()->sum();
        $stationPercentage = (int) $stationFillableCount === 0 ? 0 : ((int) $stationFilledCount / (int) $stationFillableCount) * 0.5;

        // Calculate Observation progress
        $observationParameters = $this->getObservationParameters()->mapToGroups(fn ($item, $key) => [$item['classname'] => $item['column_name']]);
        $observationFillableCount = $observationParameters->map(function ($item, $key) use ($station) {
            $station->loadMissing('observations', 'deployments');
            switch($key) {
                case 'Observation':
                    $observations = $station->observations;

                    return $observations->map(function ($observation) use ($item) {
                        return $item->map(function ($i) use ($observation) {
                            return $observation->{$i};
                        })->count();
                    })->flatten()->sum();
                case 'Program':
                    $programs = $station->programs;

                    return $programs->map(function ($program) use ($item) {
                        return $item->map(function ($i) use ($program) {
                            return $program->{$i};
                        })->count();
                    })->flatten()->sum();
                case 'ProgramStatus':
                    $programStatuses = $station->programStatuses;

                    return $programStatuses->map(function ($programStatus) use ($item) {
                        return $item->map(function ($i) use ($programStatus) {
                            return $programStatus->{$i};
                        })->count();
                    })->flatten()->sum();
                case 'Deployment':
                    $deployments = $station->deployments;

                    return $deployments->map(function ($deployment) use ($item) {
                        return $item->map(function ($i) use ($deployment) {
                            return $deployment->{$i};
                        })->count();
                    })->flatten()->sum();
            }
        })->flatten()->sum();
        $observationFilledCount = $observationParameters->map(function ($item, $key) use ($station) {
            $station->loadMissing('observations', 'deployments');
            switch($key) {
                case 'Observation':
                    $observations = $station->observations;

                    return $observations->map(function ($observation) use ($item) {
                        return $item->map(function ($i) use ($observation) {
                            return $observation->{$i};
                        })->filter()->count();
                    })->flatten()->sum();
                case 'Program':
                    $programs = $station->programs;

                    return $programs->map(function ($program) use ($item) {
                        return $item->map(function ($i) use ($program) {
                            return $program->{$i};
                        })->filter()->count();
                    })->flatten()->sum();
                case 'ProgramStatus':
                    $programStatuses = $station->programStatuses;

                    return $programStatuses->map(function ($programStatus) use ($item) {
                        return $item->map(function ($i) use ($programStatus) {
                            return $programStatus->{$i};
                        })->filter()->count();
                    })->flatten()->sum();
                case 'Deployment':
                    $deployments = $station->deployments;

                    return $deployments->map(function ($deployment) use ($item) {
                        return $item->map(function ($i) use ($deployment) {
                            return $deployment->{$i};
                        })->filter()->count();
                    })->flatten()->sum();
            }
        })->flatten()->sum();
        $observationPercentage = (int) $observationFilledCount === 0 ? 0 : ((int) $observationFillableCount / (int) $observationFilledCount) * 0.5;

        return $stationPercentage + $observationPercentage;
    }

    public function calculateExposure(Station $station): string|null
    {
        $station->loadMissing('observations', 'deployments');

        return $station->deployments->map(function ($q) {
            /** @var Deployment $deployment */
            $deployment = $q;
            $deployment->loadMissing('instrument');

            return Exposure::find($deployment->exposure_id);
        })->max('name');
    }

    public function calculateInstrument(Station $station): int
    {
        $station->loadMissing('observations', 'deployments');

        return $station->observations->each(function ($obs) {
            /** @var Observation $observation */
            $observation = $obs;
            $observation->loadMissing('deployments');

            return $observation->deployments->each(function ($dep) {
                /** @var Deployment $deployment */
                $deployment = $dep;
                $deployment->loadMissing('instrument');

                /** @var Instrument $instrument */
                $instrument = $deployment->instrument;

                return $instrument->instrument_model_id;
            });
        })->count();
    }

    protected function getStationParameters(): Collection
    {
        $classnames = [
            'Station',
            'StationCountry',
            'Coordinate',
            'StationTimezone',
            'StationSupervisingOrganization',
            'StationTopographyBathymetry',
        ];

        return $this->getParameterTextsByClassnames($classnames);
    }

    protected function getObservationParameters(): Collection
    {
        $classnames = [
            'Deployment',
            'Observation',
            'Program',
            'ProgramStatus',
        ];

        return $this->getParameterTextsByClassnames($classnames);
    }

    protected function getParameterTextsByClassnames(array $classnames): Collection
    {
        return ParameterText::where('is_calculated', true)
            ->whereIn('classname', $classnames)
            ->select('column_name', 'classname')
            ->get();
    }

    protected function getParameterTexts(): Collection
    {
        return ParameterText::where('is_calculated', true)->get();
    }
}
