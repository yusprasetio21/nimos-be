<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Location\Services\CoordinateService;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\ProgramStatus\ProgramStatus;
use App\Domains\Station\Models\Station\Station;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ObservationService
{
    /**
     * Service Injection
     *
     * @param  CoordinateService  $coordinateService
     * @param  DeploymentService  $deploymentService
     */
    public function __construct(
        public CoordinateService $coordinateService,
        public DeploymentService $deploymentService,
    ) {
    }

    /**
     * Create new Observation
     *
     * @param  array  $data
     * @param  Station  $station
     * @return Observation
     */
    public function create(array $data, Station $station): Observation
    {
        // Observation
        /** @var Observation $observation */
        $observation = Observation::create([
            'observed_variable_id' => $data['observed_variable_id'] ?? null,
            'geometry_id' => $data['geometry_id'] ?? null,
            'observing_method_id' => $data['observing_method_id'] ?? null,
            'observed_since' => $data['observed_since'] ?? null,
            'observing_until' => $data['observed_until'] ?? null,
        ]);

        $station->observations()->attach($observation->id);

        if (array_key_exists('programs', $data)) {
            if (collect(Arr::dot($data['programs']))->contains(fn ($value, $key) => Str::contains($key, '.id'))) {
                $observation->programs()->sync(collect($data['programs'])->map(fn ($item) => $item['id'])->all());
                $station->programs()->attach(collect($data['programs'])->map(fn ($item) => $item['id'])->all());
            } else {
                $programs = collect($data['programs'])->map(function ($item) {
                    $program = Program::create([
                        'program_type_id' => $item['program_type_id'] ?? null,
                        'program_specific_identifier' => $item['program_specific_identifier'] ?? null,
                    ]);

                    collect($item['program_statuses'])->each(function ($item) use ($program) {
                        ProgramStatus::create([
                            'program_id' => $program->id,
                            'from' => $item['from'] ?? null,
                            'to' => $item['to'] ?? null,
                            'affiliation_status_id' => $item['affiliation_status_id'] ?? null,
                            'declared_status_id' => $item['declared_status_id'] ?? null,
                            'assessed_status_id' => $item['assessed_status_id'] ?? null,
                        ]);
                    });

                    return $program;
                });

                $observation->programs()->sync($programs->pluck('id'));
                $station->programs()->attach($programs->pluck('id'));
            }
        }

        // Deployment
        if (
            array_key_exists('deployments', $data) &&
            count($data['deployments']) > 0
        ) {
            foreach ($data['deployments'] as $deployment) {
                $this->deploymentService->create($deployment, $observation);
            }
        }

        return $observation->load('deployments', 'stations', 'programs');
    }

    /**
     * Update Observation
     *
     * @param  array  $data
     * @return Observation
     */
    public function update(array $data, Observation $observation): Observation
    {
        // Observation
        $observation->observed_variable_id = $data['observed_variable_id'] ?? $observation->observed_variable_id;
        $observation->geometry_id = $data['geometry_id'] ?? $observation->geometry_id;
        $observation->observing_method_id = $data['observing_method_id'] ?? $observation->observing_method_id;
        $observation->observed_since = $data['observed_since'] ?? $observation->observed_since;
        $observation->observing_until = $data['observed_until'] ?? $observation->observing_until;

        if ($observation->isDirty()) {
            $observation->save();
        }

        if (array_key_exists('programs', $data)) {
            $observation->programs()->sync(collect($data['programs'])->map(fn ($item) => $item['id'])->all());
            $observation->load('stations')->stations()->each(function ($station) use ($data) {
                return $station->programs()->attach(collect($data['programs'])->map(fn ($item) => $item['id'])->all());
            });
        }

        // Deployment
        if (array_key_exists('deployments', $data)) {
            $this->deploymentService->sync($data['deployments'], $observation);
        }

        return $observation->load('deployments', 'stations', 'programs');
    }

    /**
     * Sync Observation with Station
     *
     * @param  array  $data
     * @param  Station  $station
     * @return void
     */
    public function sync(array $data, Station $station): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($data) use ($station, $ids) {
            $newObservation = $this->create($data, $station);
            $ids->push($newObservation->id);
        });

        $withIds->each(function ($value) {
            /** @var Observation $observation */
            $observation = Observation::find($value['id']);
            $this->update($value, $observation);
        });

        $station->observations()->sync($ids->toArray());
    }
}
