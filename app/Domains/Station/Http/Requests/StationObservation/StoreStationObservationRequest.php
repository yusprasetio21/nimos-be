<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\StationObservation;

use App\Domains\Station\Models\Observation\Observation;
use App\Support\Facades\ValidationHelper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreStationObservationRequest extends FormRequest
{
    /**
     * Indicates whether validation should stop after the first rule failure.
     *
     * @var bool
     */
    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            '*.id' => 'nullable|exists:observations,id',
            '*.observed_variable_id' => 'required|exists:observed_variables,id',
            '*.geometry_id' => 'required|exists:geometries,id',
            '*.programs.*.id' => 'sometimes|required|exists:programs,id',
            '*.observed_since' => 'nullable|date_format:Y-m-d',
            '*.observing_method_id' => 'nullable|exists:observing_methods,id',
            '*.deployments' => 'present|array',
            '*.deployments.*.id' => Rule::forEach(function ($value, $attribute) {
                $currentObservationAttribute = Str::of($attribute)->substr(0, 1)->append('.id')->toString();
                $currentObservationValue = $this->input($currentObservationAttribute);
                /** @var ?Observation $observation */
                $observation = Observation::find($currentObservationValue);

                /** @var ?Collection $deployments */
                $deployments = $observation?->deployments;

                /** @var string|array $deploymentIds */
                $deploymentIds = empty($deployments) ? '' : $observation?->deployments->pluck('id')->toArray();

                $rule = Rule::in($deploymentIds);

                return [
                    'nullable',
                    'exists:deployments,id',
                    $rule,
                ];
            }),
            '*.deployments.*.from' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.to' => 'nullable|date_format:Y-m-d',
            '*.deployments.*.source_of_observation_id' => 'sometimes|required|exists:source_of_observations,id',
            '*.deployments.*.distance_from_reference_surface' => 'sometimes|required|numeric',
            '*.deployments.*.reference_surface_type_id' => 'sometimes|required|exists:reference_surface_types,id',
            '*.deployments.*.application_areas' => 'present|array',
            '*.deployments.*.application_areas.*.application_area_id' => 'nullable|exists:application_areas,id',
            '*.deployments.*.exposure_id' => 'sometimes|required|exists:exposures,id',
            '*.deployments.*.configuration' => 'nullable|string',
            '*.deployments.*.representativeness_id' => 'nullable|exists:representativenesses,id',
            '*.deployments.*.measurement_leader' => 'nullable|exists:users,id',
            '*.deployments.*.organization_id' => 'nullable|exists:organizations,id',
            '*.deployments.*.is_near_real_time' => 'nullable|boolean',
            '*.deployments.*.near_real_time_url' => 'nullable|url',
            '*.deployments.*.data_centre_id' => 'nullable|exists:data_centres,id',
            '*.deployments.*.data_urls' => 'present|array',
            '*.deployments.*.data_urls.*.url' => 'nullable|url',
            '*.deployments.*.data_communication_method_id' => 'nullable|exists:data_communication_methods,id',
            '*.deployments.*.qaqc_schedule' => 'nullable|string',
            '*.deployments.*.maintenance_schedule' => 'nullable|string',
            '*.deployments.*.is_certified_observation' => 'nullable|boolean',
            '*.deployments.*.comments' => 'nullable|string',
            '*.deployments.*.photos' => 'present|array',
            '*.deployments.*.photos.*.photo' => 'sometimes|required|max:2048|image',
            '*.deployments.*.photos.*.caption' => 'sometimes|required|string',
            '*.deployments.*.photos.*.date_taken' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.photos.*.direction_of_view_id' => 'sometimes|required|exists:direction_of_views,id',
            '*.deployments.*.photos.*.angle_of_view_id' => 'sometimes|required|exists:angle_of_views,id',
            '*.deployments.*.photos.*.owner' => 'sometimes|required|string',
            '*.deployments.*.is_entitled' => 'nullable|boolean',
            '*.deployments.*.is_agreed' => 'nullable|boolean',
            '*.deployments.*.instrument.id' => 'nullable|exists:instruments,id',
            '*.deployments.*.instrument.manufacturer_id' => 'nullable|exists:manufacturers,id',
            '*.deployments.*.instrument.instrument_model_id' => 'nullable|exists:instrument_models,id',
            '*.deployments.*.instrument.serial_number' => 'nullable|alpha_num',
            '*.deployments.*.instrument.observing_method_id' => 'sometimes|required|exists:observing_methods,id',
            '*.deployments.*.instrument.method_details' => 'nullable|string',
            '*.deployments.*.instrument.method_comments' => 'nullable|string',
            '*.deployments.*.instrument.coordinates' => 'present|array',
            '*.deployments.*.instrument.coordinates.*.latitude' => 'required|numeric|between:-90,90',
            '*.deployments.*.instrument.coordinates.*.longitude' => 'required|numeric|between:-180,180',
            '*.deployments.*.instrument.coordinates.*.station_elevation' => 'required|numeric|max:20000',
            '*.deployments.*.instrument.coordinates.*.geopositioning_method_id' => 'required|exists:geopositioning_methods,id',
            '*.deployments.*.instrument.coordinates.*.from' => 'required|date_format:Y-m-d',
            '*.deployments.*.instrument.operating_statuses' => 'present|array',
            '*.deployments.*.instrument.operating_statuses.*.instrument_operating_status_id' => 'sometimes|required|exists:operating_statuses,id',
            '*.deployments.*.instrument.operating_statuses.*.from' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.instrument.operating_statuses.*.to' => 'nullable|date_format:Y-m-d',
            '*.deployments.*.instrument.firmware_version' => 'nullable|alpha_num',
            '*.deployments.*.instrument.instrument_specifications.observable_range' => 'nullable|string',
            '*.deployments.*.instrument.instrument_specifications.relative_uncertainty' => 'nullable|string',
            '*.deployments.*.instrument.instrument_specifications.absolute_uncertainty' => 'nullable|string',
            '*.deployments.*.instrument.instrument_specifications.drift_per_unit_time' => 'nullable|integer|min:0|max:100',
            '*.deployments.*.instrument.instrument_specifications.specification_url' => 'nullable|url',
            '*.deployments.*.instrument.instrument_specifications.uncertainty_evaluation_procedure' => 'nullable|exists:uncertainty_estimate_procedures,id',
            '*.deployments.*.instrument.observation_frequency_and_polarization' => 'present|array',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.use_of_frequency' => 'sometimes|required|exists:frequency_types,id',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.frequency' => 'sometimes|required|numeric',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.frequency_unit_id' => 'sometimes|required|exists:frequency_units,id',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.bandwidth' => 'nullable|numeric',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.bandwidth_unit_id' => 'nullable|exists:frequency_units,id',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.transmission_mode_id' => 'nullable|exists:transmission_modes,id',
            '*.deployments.*.instrument.observation_frequency_and_polarization.*.polarization_id' => 'nullable|exists:polarizations,id',
            '*.deployments.*.instrument.telecommunication_frequencies' => 'present|array',
            '*.deployments.*.instrument.telecommunication_frequencies.*.use_of_frequency' => 'sometimes|required|exists:frequency_types,id',
            '*.deployments.*.instrument.telecommunication_frequencies.*.frequency' => 'sometimes|required|numeric',
            '*.deployments.*.instrument.telecommunication_frequencies.*.frequency_unit_id' => 'sometimes|required|exists:frequency_units,id',
            '*.deployments.*.instrument.telecommunication_frequencies.*.bandwidth' => 'nullable|numeric',
            '*.deployments.*.instrument.telecommunication_frequencies.*.bandwidth_unit_id' => 'nullable|exists:frequency_units,id',
            '*.deployments.*.instrument.comments' => 'nullable|string',
            '*.deployments.*.instrument.maintenance_logbooks' => 'present|array',
            '*.deployments.*.instrument.maintenance_logbooks.*.maintenance_date' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.instrument.maintenance_logbooks.*.maintenance_party' => 'nullable|exists:organizations,id',
            '*.deployments.*.instrument.maintenance_logbooks.*.individual' => 'nullable|string',
            '*.deployments.*.instrument.maintenance_logbooks.*.description' => 'sometimes|required|string',
            '*.deployments.*.instrument.maintenance_logbooks.*.author' => 'nullable|string',
            '*.deployments.*.instrument.maintenance_logbooks.*.documentation_url' => 'nullable|url',
            '*.deployments.*.instrument.quality_assurance_logbooks' => 'present|array',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.location_id' => 'sometimes|required|exists:control_locations,id',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.activity_date' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.standard_type_id' => 'sometimes|required|exists:control_standards,id',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.standard_name' => 'nullable|string',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.standard_serial_number' => 'nullable|string',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.activity_result_id' => 'nullable|exists:instrument_control_results,id',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.documentation_url' => 'nullable|url',
            '*.deployments.*.instrument.quality_assurance_logbooks.*.author' => 'nullable|string',
            '*.deployments.*.data_generation' => 'present|array',
            '*.deployments.*.data_generation.*.id' => 'nullable|integer|exists:data_generations,id',
            '*.deployments.*.data_generation.*.from' => 'sometimes|required|date_format:Y-m-d',
            '*.deployments.*.data_generation.*.to' => 'nullable|date_format:Y-m-d',
            '*.deployments.*.data_generation.*.sampling.sampling_strategy_id' => 'nullable|exists:sampling_strategies,id',
            '*.deployments.*.data_generation.*.sampling.sampling_interval' => 'nullable|numeric',
            '*.deployments.*.data_generation.*.sampling.sampling_interval_unit_id' => 'nullable|exists:interval_units,id',
            '*.deployments.*.data_generation.*.sampling.sampling_period' => 'nullable|numeric',
            '*.deployments.*.data_generation.*.sampling.sampling_period_unit' => 'nullable|exists:interval_units,id',
            '*.deployments.*.data_generation.*.sampling.spatial_sampling_resolution' => 'nullable|numeric',
            '*.deployments.*.data_generation.*.sampling.sampling_procedure_id' => 'nullable|exists:sampling_procedures,id',
            '*.deployments.*.data_generation.*.sampling.sampling_procedure_description' => 'nullable|string',
            '*.deployments.*.data_generation.*.sampling.sample_treatment_id' => 'nullable|exists:sample_treatments,id',
            '*.deployments.*.data_generation.*.processing.aggregation_period' => 'nullable|numeric',
            '*.deployments.*.data_generation.*.processing.interval_unit_id' => 'nullable|exists:interval_units,id',
            '*.deployments.*.data_generation.*.processing.data_processing_method' => 'nullable|string',
            '*.deployments.*.data_generation.*.processing.software_version' => 'nullable|string',
            '*.deployments.*.data_generation.*.processing.software_repository_url' => 'nullable|url',
            '*.deployments.*.data_generation.*.processing.processing_centre' => 'nullable|exists:organizations,id',
            '*.deployments.*.data_generation.*.reporting.schedule.is_used_for_international_reporting' => 'nullable|boolean',
            '*.deployments.*.data_generation.*.reporting.schedule.reporting_interval' => 'sometimes|required|integer',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.time.from' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.time.to' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.day.from' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.day.to' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.month.from' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.month.to' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.schedule.diurnal_base_time' => 'sometimes|required|date_format:H:i',
            '*.deployments.*.data_generation.*.reporting.observation_count' => 'nullable|integer',
            '*.deployments.*.data_generation.*.reporting.measurement_unit_id' => 'sometimes|required|exists:measurement_units,id',
            '*.deployments.*.data_generation.*.reporting.data_policy_id' => 'sometimes|required|exists:data_policies,id',
            '*.deployments.*.data_generation.*.reporting.spatial_reporting_interval' => 'sometimes|required|integer',
            '*.deployments.*.data_generation.*.reporting.timeliness' => 'nullable|integer',
            '*.deployments.*.data_generation.*.reporting.timeliness_unit' => 'nullable|exists:interval_units,id',
            '*.deployments.*.data_generation.*.reporting.numerical_resolution' => 'nullable|integer',
            '*.deployments.*.data_generation.*.reporting.level_of_data_id' => 'nullable|exists:level_of_data,id',
            '*.deployments.*.data_generation.*.reporting.data_format_id' => 'nullable|exists:data_formats,id',
            '*.deployments.*.data_generation.*.reporting.data_format_version' => 'nullable|string',
            '*.deployments.*.data_generation.*.reporting.reference_datum' => 'sometimes|required|string',
            '*.deployments.*.data_generation.*.reporting.reference_time_id' => 'nullable|exists:reference_times,id',
            '*.deployments.*.data_generation.*.reporting.is_traceable' => 'nullable|boolean',
            '*.deployments.*.data_generation.*.reporting.quality_flag_system_id' => 'nullable|exists:quality_flag_systems,id',
            '*.deployments.*.data_generation.*.reporting.is_primary' => 'nullable|boolean',
            '*.deployments.*.data_generation.*.reporting.timestamp_meaning_id' => 'sometimes|required|exists:timestamp_meanings,id',
            '*.deployments.*.data_generation.*.reporting.attribution.title_of_work' => 'nullable|string',
            '*.deployments.*.data_generation.*.reporting.attribution.attribution_url' => 'nullable|url',
            '*.deployments.*.data_generation.*.reporting.attribution.originator_of_work' => 'nullable|string',
            '*.deployments.*.data_generation.*.reporting.attribution.source_work_url' => 'nullable|url',
        ];
    }

    /**
     * Prepare the data for validation.

     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $data = collect($this->input())->map(function ($item) {
            return collect($item)->map(function ($deployment, $key) {
                if ($key === 'observed_since') {
                    return empty($deployment) ? null : ValidationHelper::parseDate($deployment);
                }

                if ($key === 'deployments') {
                    return collect($deployment)->map(function ($dpy) {
                        return collect($dpy)->map(function ($i, $k) {
                            if (in_array($k, ['from', 'to'])) {
                                return empty($i) ? null : ValidationHelper::parseDate($i);
                            }

                            if ($k == 'photos') {
                                return collect($i)->map(function ($p, $kp) {
                                    if ($kp === 'date_taken') {
                                        return empty($p) ? null : ValidationHelper::parseDate($p);
                                    }

                                    return $p;
                                })->all();
                            }

                            if ($k === 'instrument') {
                                return collect($i)->map(function ($ins, $kins) {
                                    if (gettype($ins) === 'array' && $kins !== 'instrument_specifications') {
                                        return collect($ins)->map(function ($child) {
                                            return collect($child)->map(function ($c, $kc) {
                                                if (in_array($kc, ['from', 'to', 'maintenance_date', 'activity_date'])) {
                                                    return empty($c) ? null : ValidationHelper::parseDate($c);
                                                }

                                                return $c;
                                            })->all();
                                        })->all();
                                    }

                                    return $ins;
                                })->all();
                            }

                            if ($k === 'data_generation') {
                                return collect($i)->map(function ($dataGenerations) {
                                    return collect($dataGenerations)->map(function ($dg, $kdg) {
                                        if (in_array($kdg, ['from', 'to'])) {
                                            return empty($dg) ? null : ValidationHelper::parseDate($dg);
                                        }

                                        if (gettype($dg) === 'array') {
                                            return collect($dg)->map(function ($c, $kc) {
                                                if (in_array($kc, ['created_at', 'updated_at'])) {
                                                    return empty($c) ? null : ValidationHelper::parseDate($c);
                                                }

                                                if ($kc === 'schedule') {
                                                    return collect($c)->map(function ($schedule, $ks) {
                                                        if ($ks === 'is_used_for_international_reporting') {
                                                            return boolval($schedule);
                                                        }

                                                        if ($ks === 'diurnal_base_time') {
                                                            return empty($schedule) ? null : ValidationHelper::parseDate($schedule, 'H:i');
                                                        }

                                                        return $schedule;
                                                    })->all();
                                                }

                                                return $c;
                                            })->all();
                                        }

                                        return $dg;
                                    })->all();
                                })->all();
                            }

                            return $i;
                        })->all();
                    })->all();
                }

                return $deployment;
            })->all();
        })->all();

        $this->merge($data);
    }
}
