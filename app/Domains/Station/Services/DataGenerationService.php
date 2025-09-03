<?php

declare(strict_types=1);

namespace App\Domains\Station\Services;

use App\Domains\Station\Data\AttributionData;
use App\Domains\Station\Data\ScheduleData;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Processing\Processing;
use App\Domains\Station\Models\Reporting\Reporting;
use App\Domains\Station\Models\Sampling\Sampling;

class DataGenerationService
{
    /**
     * Create new DataGeneration
     *
     * @param  array  $data
     * @param  Deployment  $deployment
     * @return DataGeneration
     */
    public function create(array $data, Deployment $deployment): DataGeneration
    {
        /** @var Sampling $sampling */
        $sampling = Sampling::create([
            'sampling_strategy_id' => $data['sampling']['sampling_strategy_id'] ?? null,
            'interval' => $data['sampling']['sampling_interval'] ?? null,
            'interval_unit_id' => $data['sampling']['sampling_interval_unit_id'] ?? null,
            'period' => $data['sampling']['sampling_period'] ?? null,
            'period_unit' => $data['sampling']['sampling_period_unit'] ?? null,
            'spatial_sampling_resolution' => $data['sampling']['spatial_sampling_resolution'] ?? null,
            'sampling_procedure_id' => $data['sampling']['sampling_procedure_id'] ?? null,
            'sampling_procedure_description' => $data['sampling']['sampling_procedure_description'] ?? null,
            'sample_treatment_id' => $data['sampling']['sample_treatment_id'] ?? null,
        ]);

        /** @var Processing $processing */
        $processing = Processing::create([
            'aggregation_period' => $data['processing']['aggregation_period'] ?? null,
            'interval_unit_id' => $data['processing']['interval_unit_id'] ?? null,
            'data_processing_method' => $data['processing']['data_processing_method'] ?? null,
            'software_version' => $data['processing']['software_version'] ?? null,
            'software_repository_url' => $data['processing']['software_repository_url'] ?? null,
            'processing_centre' => $data['processing']['processing_centre'] ?? null,
        ]);

        /** @var Reporting $reporting */
        $reporting = Reporting::create([
            'schedule' => ScheduleData::from($data['reporting']['schedule']),
            'observation_count' => $data['reporting']['observation_count'] ?? null,
            'measurement_unit_id' => $data['reporting']['measurement_unit_id'] ?? null,
            'data_policy_id' => $data['reporting']['data_policy_id'] ?? null,
            'spatial_reporting_interval' => $data['reporting']['spatial_reporting_interval'] ?? null,
            'timeliness' => $data['reporting']['timeliness'] ?? null,
            'timeliness_unit' => $data['reporting']['timeliness_unit'] ?? null,
            'numerical_resolution' => $data['reporting']['numerical_resolution'] ?? null,
            'level_of_data_id' => $data['reporting']['level_of_data_id'] ?? null,
            'data_format_id' => $data['reporting']['data_format_id'] ?? null,
            'data_format_version' => $data['reporting']['data_format_version'] ?? null,
            'reference_datum' => $data['reporting']['reference_datum'] ?? null,
            'reference_time_id' => $data['reporting']['reference_time_id'] ?? null,
            'is_traceable' => $data['reporting']['is_traceable'] ?? false,
            'quality_flag_system_id' => $data['reporting']['quality_flag_system_id'] ?? null,
            'is_primary' => $data['reporting']['is_primary'] ?? false,
            'timestamp_meaning_id' => $data['reporting']['timestamp_meaning_id'] ?? null,
            'attribution' => array_key_exists('attribution', $data['reporting']) ? AttributionData::from($data['reporting']['attribution']) : null,
        ]);

        $dataGeneration = DataGeneration::create([
            'deployment_id' => $deployment->id,
            'from' => $data['from'] ?? null,
            'to' => $data['to'] ?? null,
            'sampling_id' => $sampling->id,
            'processing_id' => $processing->id,
            'reporting_id' => $reporting->id,
        ]);

        return $dataGeneration->loadMissing(
            'sampling',
            'processing',
            'reporting',
        );
    }

    /**
     * Create new DataGeneration
     *
     * @param  array  $data
     * @param  Deployment  $deployment
     * @return DataGeneration
     */
    public function update(array $data, Deployment $deployment): DataGeneration
    {
        /** @var DataGeneration $dataGeneration */
        $dataGeneration = $deployment->dataGenerations()->where('id', $data['id'])->first() ?? DataGeneration::find($data['id']);
        $dataGeneration->from = $data['from'] ?? $dataGeneration->from;
        $dataGeneration->to = $data['to'] ?? null;

        if ($dataGeneration->isDirty()) {
            $dataGeneration->save();
        }

        /** @var Sampling $sampling */
        $sampling = $dataGeneration->sampling;
        $sampling->sampling_strategy_id = $data['sampling']['sampling_strategy_id'] ?? $sampling->sampling_strategy_id;
        $sampling->interval = $data['sampling']['sampling_interval'] ?? $sampling->interval;
        $sampling->interval_unit_id = $data['sampling']['sampling_interval_unit_id'] ?? $sampling->interval_unit_id;
        $sampling->period = $data['sampling']['sampling_period'] ?? $sampling->period;
        $sampling->period_unit = $data['sampling']['sampling_period_unit'] ?? $sampling->period_unit;
        $sampling->spatial_sampling_resolution = $data['sampling']['spatial_sampling_resolution'] ?? $sampling->spatial_sampling_resolution;
        $sampling->sampling_procedure_id = $data['sampling']['sampling_procedure_id'] ?? $sampling->sampling_procedure_id;
        $sampling->sampling_procedure_description = $data['sampling']['sampling_procedure_description'] ?? $sampling->sampling_procedure_description;
        $sampling->sample_treatment_id = $data['sampling']['sample_treatment_id'] ?? $sampling->sample_treatment_id;

        if ($sampling->isDirty()) {
            $sampling->save();
        }

        /** @var Processing $processing */
        $processing = $dataGeneration->processing;
        $processing->aggregation_period = $data['processing']['aggregation_period'] ?? $processing->aggregation_period;
        $processing->interval_unit_id = $data['processing']['interval_unit_id'] ?? $processing->interval_unit_id;
        $processing->data_processing_method = $data['processing']['data_processing_method'] ?? $processing->data_processing_method;
        $processing->software_version = $data['processing']['software_version'] ?? $processing->software_version;
        $processing->software_repository_url = $data['processing']['software_repository_url'] ?? $processing->software_repository_url;
        $processing->processing_centre = $data['processing']['processing_centre'] ?? $processing->processing_centre;

        if ($processing->isDirty()) {
            $processing->save();
        }

        /** @var Reporting $reporting */
        $reporting = $dataGeneration->reporting;
        $reporting->observation_count = $data['reporting']['observation_count'] ?? $reporting->observation_count;
        $reporting->measurement_unit_id = $data['reporting']['measurement_unit_id'] ?? $reporting->measurement_unit_id;
        $reporting->data_policy_id = $data['reporting']['data_policy_id'] ?? $reporting->data_policy_id;
        $reporting->spatial_reporting_interval = $data['reporting']['spatial_reporting_interval'] ?? $reporting->spatial_reporting_interval;
        $reporting->timeliness = $data['reporting']['timeliness'] ?? $reporting->timeliness;
        $reporting->timeliness_unit = $data['reporting']['timeliness_unit'] ?? $reporting->timeliness_unit;
        $reporting->numerical_resolution = $data['reporting']['numerical_resolution'] ?? $reporting->numerical_resolution;
        $reporting->level_of_data_id = $data['reporting']['level_of_data_id'] ?? $reporting->level_of_data_id;
        $reporting->data_format_id = $data['reporting']['data_format_id'] ?? $reporting->data_format_id;
        $reporting->data_format_version = $data['reporting']['data_format_version'] ?? $reporting->data_format_version;
        $reporting->reference_datum = $data['reporting']['reference_datum'] ?? $reporting->reference_datum;
        $reporting->reference_time_id = $data['reporting']['reference_time_id'] ?? $reporting->reference_time_id;
        $reporting->is_traceable = $data['reporting']['is_traceable'] ?? $reporting->is_traceable;
        $reporting->quality_flag_system_id = $data['reporting']['quality_flag_system_id'] ?? $reporting->quality_flag_system_id;
        $reporting->is_primary = $data['reporting']['is_primary'] ?? $reporting->is_primary;
        $reporting->timestamp_meaning_id = $data['reporting']['timestamp_meaning_id'] ?? $reporting->timestamp_meaning_id;
        $reporting->schedule = ScheduleData::from($data['reporting']['schedule']);
        $reporting->attribution = array_key_exists('attribution', $data['reporting']) ? AttributionData::from($data['reporting']['attribution']) : $reporting->attribution;

        if ($reporting->isDirty()) {
            $reporting->save();
        }

        return $dataGeneration->loadMissing(
            'sampling',
            'processing',
            'reporting',
        );
    }

    /**
     * Sync DataGeneration with Deployment
     *
     * @param  array  $data
     * @param  Deployment  $deployment
     * @return void
     */
    public function sync(array $data, Deployment $deployment): void
    {
        $collection = collect($data);
        $withIds = $collection->filter(fn ($v) => collect($v)->has('id'));
        $withoutIds = $collection->reject(fn ($v) => collect($v)->has('id'));
        $ids = $withIds->pluck('id');

        $withoutIds->each(function ($data) use ($deployment, $ids) {
            $newDataGeneration = $this->create($data, $deployment);
            $ids->push($newDataGeneration->id);
        });

        $withIds->each(function ($value) use ($deployment) {
            $this->update($value, $deployment);
        });

        if (empty($ids->toArray())) {
            DataGeneration::where('deployment_id', $deployment->id)->delete();
        } else {
            $deployment->dataGenerations()->whereNotIn('data_generations.id', $ids->toArray())->delete();
        }
    }
}
