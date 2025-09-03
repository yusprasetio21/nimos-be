<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Models\DataUrl\DataUrl;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Observation\Observation;

class DeploymentService
{
    /**
     * Service Injection
     *
     * @param  StationMediaService  $stationMediaService
     * @param  InstrumentService  $instrumentService
     */
    public function __construct(
        public StationMediaService $stationMediaService,
        public InstrumentService $instrumentService,
        public DataGenerationService $dataGenerationService,
    ) {
    }

    public function create(array $data, Observation $observation): Deployment
    {
        /** @var Deployment $deployment */
        $deployment = Deployment::create([
            'observation_id' => $observation->id,
            'from' => empty($observation->observed_since) ? (empty($data['from']) ? null : $data['from']) : $observation->observed_since,
            'to' => $data['to'] ?? null,
            'source_of_observation_id' => $data['source_of_observation_id'] ?? null,
            'distance' => $data['distance_from_reference_surface'] ?? null,
            'reference_surface_type_id' => $data['reference_surface_type_id'] ?? null,
            'exposure_id' => $data['exposure_id'] ?? null,
            'configuration' => $data['configuration'] ?? null,
            'representativeness_id' => $data['representativeness_id'] ?? null,
            'measurement_leader' => $data['measurement_leader'] ?? null,
            'organization_id' => $data['organization_id'] ?? null,
            'is_near_real_time' => $data['is_near_real_time'] ?? false,
            'near_real_time_url' => $data['near_real_time_url'] ?? null,
            'data_centre_id' => $data['data_centre_id'] ?? null,
            'data_communication_method_id' => $data['data_communication_method_id'] ?? null,
            'qaqc_schedule' => $data['qaqc_schedule'] ?? null,
            'maintenance_schedule' => $data['maintenance_schedule'] ?? null,
            'is_certified_observation' => $data['is_certified_observation'] ?? false,
            'comments' => $data['comments'] ?? null,
        ]);

        // application_areas
        if (
            array_key_exists('application_areas', $data) &&
            count($data['application_areas']) > 0
        ) {
            $deployment->applicationAreas()->sync(collect($data['application_areas'])->map(fn ($q) => $q['application_area_id'])->all());
        }

        // data_url
        if (
            array_key_exists('data_urls', $data) &&
            count($data['data_urls']) > 0
        ) {
            foreach ($data['data_urls'] as $url) {
                DataUrl::create([
                    'deployment_id' => $deployment->id,
                    'url' => $url['url'],
                ]);
            }
        }

        // photos
        if (
            array_key_exists('photos', $data) &&
            count($data['photos']) > 0
        ) {
            $this->stationMediaService->createNewPhoto($data['photos'], $deployment, 'data_photos');
        }

        // Instrument
        if (
            array_key_exists('instrument', $data) &&
            count($data['instrument']) > 0
        ) {
            $this->instrumentService->create($data['instrument'], $deployment);
        }

        // DataGeneration
        if (
            array_key_exists('data_generation', $data) &&
            count($data['data_generation']) > 0
        ) {
            foreach ($data['data_generation'] as $dataGeneration) {
                $this->dataGenerationService->create($dataGeneration, $deployment);
            }
        }

        return $deployment->loadMissing(
            'sourceOfObservation',
            'referenceSurfaceType',
            'representativeness',
            'organization',
            'dataCentre',
            'dataCommunicationMethod',
            'applicationAreas',
            'dataUrls',
            'instrument',
            'dataGenerations',
        );
    }

    public function update(array $data, Observation $observation): Deployment
    {
        /** @var Deployment $deployment */
        $deployment = Deployment::find($data['id']);
        $deployment->from = $data['from'] ?? $deployment->from;
        $deployment->to = $data['to'] ?? null;
        $deployment->source_of_observation_id = $data['source_of_observation_id'] ?? $deployment->source_of_observation_id;
        $deployment->distance = $data['distance_from_reference_surface'] ?? $deployment->distance;
        $deployment->reference_surface_type_id = $data['reference_surface_type_id'] ?? $deployment->reference_surface_type_id;
        $deployment->exposure_id = $data['exposure_id'] ?? $deployment->exposure_id;
        $deployment->configuration = $data['configuration'] ?? $deployment->configuration;
        $deployment->representativeness_id = $data['representativeness_id'] ?? $deployment->representativeness_id;
        $deployment->measurement_leader = $data['measurement_leader'] ?? $deployment->measurement_leader;
        $deployment->organization_id = $data['organization_id'] ?? $deployment->organization_id;
        $deployment->is_near_real_time = $data['is_near_real_time'] ?? $deployment->is_near_real_time;
        $deployment->near_real_time_url = $data['near_real_time_url'] ?? $deployment->near_real_time_url;
        $deployment->data_centre_id = $data['data_centre_id'] ?? $deployment->data_centre_id;
        $deployment->data_communication_method_id = $data['data_communication_method_id'] ?? $deployment->data_communication_method_id;
        $deployment->qaqc_schedule = $data['qaqc_schedule'] ?? $deployment->qaqc_schedule;
        $deployment->maintenance_schedule = $data['maintenance_schedule'] ?? $deployment->maintenance_schedule;
        $deployment->is_certified_observation = $data['is_certified_observation'] ?? $deployment->is_certified_observation;
        $deployment->comments = $data['comments'] ?? $deployment->comments;

        if ($deployment->isDirty()) {
            $deployment->save();
        }

        // application_areas
        if (array_key_exists('application_areas', $data)) {
            $deployment->applicationAreas()->sync(collect($data['application_areas'])->map(fn ($q) => $q['application_area_id'])->all());
        }

        // data_url
        if (array_key_exists('data_urls', $data)) {
            if (count($data['data_urls']) === 0) {
                DataUrl::where('deployment_id', $deployment->id)->delete();
            } else {
                $dataUrlIds = collect($data['data_urls'])->pluck('id')->filter();
                foreach ($data['data_urls'] as $url) {
                    if (array_key_exists('id', $url)) {
                        /** @var DataUrl $dataUrl */
                        $dataUrl = DataUrl::find($url['id']);
                        $dataUrl->url = $url['url'];
                        $dataUrl->save();
                    } else {
                        $newDataUrl = DataUrl::create([
                            'deployment_id' => $deployment->id,
                            'url' => $url['url'],
                        ]);
                        $dataUrlIds->push($newDataUrl->id);
                    }
                }
                DataUrl::where('deployment_id', $deployment->id)->whereNotIn('id', $dataUrlIds->all())->delete();
            }
        }

        // photos
        if (
            array_key_exists('photos', $data) &&
            count($data['photos']) > 0
        ) {
            $this->stationMediaService->syncPhoto($data['photos'], $deployment, 'data_photos');
        }

        // Instrument
        if (
            array_key_exists('instrument', $data) &&
            count($data['instrument']) > 0
        ) {
            $this->instrumentService->sync($data['instrument'], $deployment);
        }

        // DataGeneration
        if (
            array_key_exists('data_generation', $data) &&
            count($data['data_generation']) > 0
        ) {
            $this->dataGenerationService->sync($data['data_generation'], $deployment);
        }

        return $deployment->loadMissing(
            'sourceOfObservation',
            'referenceSurfaceType',
            'representativeness',
            'organization',
            'dataCentre',
            'dataCommunicationMethod',
            'applicationAreas',
            'instrument',
            'dataGenerations',
        );
    }

    /**
     * Sync Deployment with Observation
     *
     * @param  array  $data
     * @param  Observation  $observation
     * @return void
     */
    public function sync(array $data, Observation $observation): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($data) use ($observation, $ids) {
            $newObservation = $this->create($data, $observation);
            $ids->push($newObservation->id);
        });

        $withIds->each(function ($value) use ($observation) {
            $this->update($value, $observation);
        });

        if (empty($ids->toArray())) {
            Deployment::where('observation_id', $observation->id)->delete();
        } else {
            $observation->deployments()->whereNotIn('deployments.id', $ids->toArray())->delete();
        }
    }
}
