<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Controllers\Lists;

use App\Domains\Location\Models\Coordinate\Coordinate;
use App\Domains\Station\Http\Resources\DataGenerationResource;
use App\Domains\Station\Http\Resources\DeploymentResource;
use App\Domains\Station\Http\Resources\InstrumentResource;
use App\Domains\Station\Models\DataGeneration\DataGeneration;
use App\Domains\Station\Models\Deployment\Deployment;
use App\Domains\Station\Models\Instrument\Instrument;
use App\Domains\Station\Models\MaintenanceLogbook\MaintenanceLogbook;
use App\Domains\Station\Models\Observation\Observation;
use App\Domains\Station\Models\ObservationPolarizationFrequency\ObservationPolarizationFrequency;
use App\Domains\Station\Models\Program\Program;
use App\Domains\Station\Models\QualityAssuranceLogbook\QualityAssuranceLogbook;
use App\Domains\Station\Models\Station\Station;
use App\Domains\Station\Models\TelecommunicationFrequency\TelecommunicationFrequency;
use App\Domains\UnitType\Models\OperatingStatus\OperatingStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class StationWithChildrenController extends Controller
{
    public function programs(Station $station): JsonResponse
    {
        return response()->json(
            $station->programs->unique()->toArray()
        );
    }

    public function program(Station $station, Program $program): JsonResponse
    {
        return response()->json(
            $program
        );
    }

    public function observations(Station $station): JsonResponse
    {
        /** @var Observation $observations */
        $observations = $station->observations->load('programs')->unique()->map(function ($ob) {
            /** @var Observation $observation */
            $observation = $ob;

            $deployments = $observation->load('deployments')->deployments->map(function ($d) {
                /** @var Deployment $deployment */
                $deployment = $d;

                /** @var Instrument $instrument */
                $instrument = $deployment->load('instrument')->instrument;

                /** @var array $coordinates */
                $coordinates = $instrument->coordinates->map(function ($co) {
                    /** @var Coordinate $coordinate */
                    $coordinate = $co;

                    return [
                        'id' => $coordinate->id,
                        'latitude' => $coordinate->geo_location->getLat(),
                        'longitude' => $coordinate->geo_location->getLng(),
                        'station_elevation' => $coordinate->elevation,
                        'geopositioning_method_id' => $coordinate->geopositioning_method_id,
                        'from' => $coordinate->from,
                    ];
                })->toArray();

                /** @var array $operatingStatuses */
                $operatingStatuses = $instrument->operatingStatuses->map(function ($op) {
                    /** @var OperatingStatus $operatingStatus */
                    $operatingStatus = $op;

                    return [
                        // @phpstan-ignore-next-line
                        'id' => $operatingStatus->pivot->id,
                        'instrument_operating_status_id' => $operatingStatus->id,
                        // @phpstan-ignore-next-line
                        'from' => $operatingStatus->pivot->from,
                        // @phpstan-ignore-next-line
                        'to' => $operatingStatus->pivot->to,
                    ];
                })->toArray();

                /** @var array $observationPolarizationFrequencies */
                $observationPolarizationFrequencies = $instrument->observationPolarizationFrequencies->map(function ($obf) {
                    /** @var ObservationPolarizationFrequency */
                    $observationPolarizationFrequency = $obf;

                    return [
                        'id' => $observationPolarizationFrequency->id,
                        'use_of_frequency' => $observationPolarizationFrequency->frequency_type_id,
                        'frequency' => $observationPolarizationFrequency->frequency,
                        'frequency_unit_id' => $observationPolarizationFrequency->frequency_unit_id,
                        'bandwidth' => $observationPolarizationFrequency->bandwidth,
                        'bandwidth_unit_id' => $observationPolarizationFrequency->bandwidth_unit_id,
                        'transmission_mode_id' => $observationPolarizationFrequency->transmission_mode_id,
                        'polarization_id' => $observationPolarizationFrequency->polarization_id,
                    ];
                })->toArray();

                /** @var array $telecommunicationFrequencies */
                $telecommunicationFrequencies = $instrument->telecommunicationFrequencies->map(function ($tf) {
                    /** @var TelecommunicationFrequency $telecommunicationFrequency */
                    $telecommunicationFrequency = $tf;

                    return [
                        'id' => $telecommunicationFrequency->id,
                        'use_of_frequency' => $telecommunicationFrequency->frequency_type_id,
                        'frequency' => $telecommunicationFrequency->frequency,
                        'frequency_unit_id' => $telecommunicationFrequency->frequency_unit_id,
                        'bandwidth' => $telecommunicationFrequency->bandwidth,
                        'bandwidth_unit_id' => $telecommunicationFrequency->bandwidth_unit_id,
                    ];
                })->toArray();

                /** @var array $maintenanceLogbooks */
                $maintenanceLogbooks = $instrument->maintenanceLogbooks->map(function ($ml) {
                    /** @var MaintenanceLogbook $maintenanceLogbook */
                    $maintenanceLogbook = $ml;

                    return [
                        'id' => $maintenanceLogbook->id,
                        'maintenance_date' => $maintenanceLogbook->maintenance_date,
                        'maintenance_party' => $maintenanceLogbook->maintenance_party,
                        'individual' => $maintenanceLogbook->individual,
                        'description' => $maintenanceLogbook->description,
                        'author' => $maintenanceLogbook->author,
                        'documentation_url' => $maintenanceLogbook->documentation_url,
                    ];
                })->toArray();

                /** @var array $qualityAssuranceLogbooks */
                $qualityAssuranceLogbooks = $instrument->qualityAssuranceLogbooks->map(function ($qal) {
                    /** @var QualityAssuranceLogbook $qualityAssuranceLogbook */
                    $qualityAssuranceLogbook = $qal;

                    return [
                        'id' => $qualityAssuranceLogbook->id,
                        'location_id' => $qualityAssuranceLogbook->control_location_id,
                        'activity_date' => $qualityAssuranceLogbook->activity_date,
                        'standard_type_id' => $qualityAssuranceLogbook->control_standard_id,
                        'standard_name' => $qualityAssuranceLogbook->standard_name,
                        'standard_serial_number' => $qualityAssuranceLogbook->standard_serial_number,
                        'activity_result_id' => $qualityAssuranceLogbook->instrument_control_result_id,
                        'documentation_url' => $qualityAssuranceLogbook->documentation_url,
                        'author' => $qualityAssuranceLogbook->author,
                    ];
                })->toArray();

                $currentInstrument = [
                    'id' => $instrument->id,
                    'manufacturer_id' => $instrument->manufacturer_id,
                    'instrument_model_id' => $instrument->instrument_model_id,
                    'serial_number' => $instrument->serial_number,
                    'observing_method_id' => $instrument->observing_method_id,
                    'method_details' => $instrument->method_details,
                    'method_comments' => $instrument->method_comments,
                    'coordinates' => $coordinates,
                    'operating_statuses' => $operatingStatuses,
                    'firmware_version' => $instrument->firmware_version,
                    'instrument_specifications' => $instrument->specifications,
                    'observation_frequency_and_polarization' => $observationPolarizationFrequencies,
                    'telecommunication_frequencies' => $telecommunicationFrequencies,
                    'comments' => $instrument->comments,
                    'maintenance_logbooks' => $maintenanceLogbooks,
                    'quality_assurance_logbooks' => $qualityAssuranceLogbooks,
                ];

                /** @var array $dataGenerations */
                $dataGenerations = $deployment->load('dataGenerations')->dataGenerations->map(function ($dg) {
                    /** @var DataGeneration $dataGeneration */
                    $dataGeneration = $dg;

                    return [
                        'id' => $dataGeneration->id,
                        'from' => $dataGeneration->from,
                        'to' => $dataGeneration->to,
                        'sampling' => $dataGeneration->sampling,
                        'processing' => $dataGeneration->processing,
                        'reporting' => $dataGeneration->reporting,
                    ];
                })->toArray();

                return [
                    'id' => $deployment->id,
                    'from' => $deployment->from,
                    'to' => $deployment->to,
                    'source_of_observation_id' => $deployment->source_of_observation_id,
                    'distance_from_reference_surface' => $deployment->distance,
                    'reference_surface_type_id' => $deployment->reference_surface_type_id,
                    'application_areas' => $deployment->applicationAreas,
                    'exposure_id' => $deployment->exposure_id,
                    'configuration' => $deployment->configuration,
                    'representativeness_id' => $deployment->representativeness_id,
                    'measurement_leader' => $deployment->measurement_leader,
                    'organization_id' => $deployment->organization_id,
                    'is_near_real_time' => (int) $deployment->is_near_real_time,
                    'near_real_time_url' => $deployment->near_real_time_url,
                    'data_centre_id' => $deployment->data_centre_id,
                    'data_communication_method_id' => $deployment->data_communication_method_id,
                    'qaqc_schedule' => $deployment->qaqc_schedule,
                    'maintenance_schedule' => $deployment->maintenance_schedule,
                    'is_certified_observation' => (int) $deployment->is_certified_observation,
                    'comments' => $deployment->comments,
                    'photo' => $deployment->getMedia('deployment_photos'),
                    'instrument' => $currentInstrument,
                    'data_generation' => $dataGenerations,
                ];
            })->toArray();

            return [
                'id' => $observation->id,
                'observed_variable_id' => $observation->observed_variable_id,
                'geometry_id' => $observation->geometry_id,
                'programs' => $observation->programs->map(fn ($program) => ['id' => $program->id]),
                'observed_since' => $observation->observed_since,
                'observing_method_id' => $observation->observing_method_id,
                'deployments' => $deployments,
            ];
        })->toArray();

        return response()->json($observations);
    }

    public function observation(Station $station, Observation $observation): JsonResponse
    {
        return response()->json(
            $observation
        );
    }

    public function deployments(Station $station, Observation $observation): JsonResponse
    {
        /** @var Observation $currentObservation */
        $currentObservation = $station->observations->unique()->where('id', $observation->id)->first();

        /** @var array $deployments */
        $deployments = $currentObservation->load('deployments')->deployments->map(function ($d) {
            /** @var Deployment $deployment */
            $deployment = $d;

            /** @var Instrument $instrument */
            $instrument = $deployment->load('instrument')->instrument;

            /** @var array $coordinates */
            $coordinates = $instrument->coordinates->map(function ($co) {
                /** @var Coordinate $coordinate */
                $coordinate = $co;

                return [
                    'id' => $coordinate->id,
                    'latitude' => $coordinate->geo_location->getLat(),
                    'longitude' => $coordinate->geo_location->getLng(),
                    'station_elevation' => $coordinate->elevation,
                    'geopositioning_method_id' => $coordinate->geopositioning_method_id,
                    'from' => $coordinate->from,
                ];
            })->toArray();

            /** @var array $operatingStatuses */
            $operatingStatuses = $instrument->operatingStatuses->map(function ($op) {
                /** @var OperatingStatus $operatingStatus */
                $operatingStatus = $op;

                return [
                    // @phpstan-ignore-next-line
                    'id' => $operatingStatus->pivot->id,
                    'instrument_operating_status_id' => $operatingStatus->id,
                    // @phpstan-ignore-next-line
                    'from' => $operatingStatus->pivot->from,
                    // @phpstan-ignore-next-line
                    'to' => $operatingStatus->pivot->to,
                ];
            })->toArray();

            /** @var array $observationPolarizationFrequencies */
            $observationPolarizationFrequencies = $instrument->observationPolarizationFrequencies->map(function ($obf) {
                /** @var ObservationPolarizationFrequency */
                $observationPolarizationFrequency = $obf;

                return [
                    'id' => $observationPolarizationFrequency->id,
                    'use_of_frequency' => $observationPolarizationFrequency->frequency_type_id,
                    'frequency' => $observationPolarizationFrequency->frequency,
                    'frequency_unit_id' => $observationPolarizationFrequency->frequency_unit_id,
                    'bandwidth' => $observationPolarizationFrequency->bandwidth,
                    'bandwidth_unit_id' => $observationPolarizationFrequency->bandwidth_unit_id,
                    'transmission_mode_id' => $observationPolarizationFrequency->transmission_mode_id,
                    'polarization_id' => $observationPolarizationFrequency->polarization_id,
                ];
            })->toArray();

            /** @var array $telecommunicationFrequencies */
            $telecommunicationFrequencies = $instrument->telecommunicationFrequencies->map(function ($tf) {
                /** @var TelecommunicationFrequency $telecommunicationFrequency */
                $telecommunicationFrequency = $tf;

                return [
                    'id' => $telecommunicationFrequency->id,
                    'use_of_frequency' => $telecommunicationFrequency->frequency_type_id,
                    'frequency' => $telecommunicationFrequency->frequency,
                    'frequency_unit_id' => $telecommunicationFrequency->frequency_unit_id,
                    'bandwidth' => $telecommunicationFrequency->bandwidth,
                    'bandwidth_unit_id' => $telecommunicationFrequency->bandwidth_unit_id,
                ];
            })->toArray();

            /** @var array $maintenanceLogbooks */
            $maintenanceLogbooks = $instrument->maintenanceLogbooks->map(function ($ml) {
                /** @var MaintenanceLogbook $maintenanceLogbook */
                $maintenanceLogbook = $ml;

                return [
                    'id' => $maintenanceLogbook->id,
                    'maintenance_date' => $maintenanceLogbook->maintenance_date,
                    'maintenance_party' => $maintenanceLogbook->maintenance_party,
                    'individual' => $maintenanceLogbook->individual,
                    'description' => $maintenanceLogbook->description,
                    'author' => $maintenanceLogbook->author,
                    'documentation_url' => $maintenanceLogbook->documentation_url,
                ];
            })->toArray();

            /** @var array $qualityAssuranceLogbooks */
            $qualityAssuranceLogbooks = $instrument->qualityAssuranceLogbooks->map(function ($qal) {
                /** @var QualityAssuranceLogbook $qualityAssuranceLogbook */
                $qualityAssuranceLogbook = $qal;

                return [
                    'id' => $qualityAssuranceLogbook->id,
                    'location_id' => $qualityAssuranceLogbook->control_location_id,
                    'activity_date' => $qualityAssuranceLogbook->activity_date,
                    'standard_type_id' => $qualityAssuranceLogbook->control_standard_id,
                    'standard_name' => $qualityAssuranceLogbook->standard_name,
                    'standard_serial_number' => $qualityAssuranceLogbook->standard_serial_number,
                    'activity_result_id' => $qualityAssuranceLogbook->instrument_control_result_id,
                    'documentation_url' => $qualityAssuranceLogbook->documentation_url,
                    'author' => $qualityAssuranceLogbook->author,
                ];
            })->toArray();

            $currentInstrument = [
                'id' => $instrument->id,
                'manufacturer_id' => $instrument->manufacturer_id,
                'instrument_model_id' => $instrument->instrument_model_id,
                'serial_number' => $instrument->serial_number,
                'observing_method_id' => $instrument->observing_method_id,
                'method_details' => $instrument->method_details,
                'method_comments' => $instrument->method_comments,
                'coordinates' => $coordinates,
                'operating_statuses' => $operatingStatuses,
                'firmware_version' => $instrument->firmware_version,
                'instrument_specifications' => $instrument->specifications,
                'observation_frequency_and_polarization' => $observationPolarizationFrequencies,
                'telecommunication_frequencies' => $telecommunicationFrequencies,
                'comments' => $instrument->comments,
                'maintenance_logbooks' => $maintenanceLogbooks,
                'quality_assurance_logbooks' => $qualityAssuranceLogbooks,
            ];

            /** @var array $dataGenerations */
            $dataGenerations = $deployment->load('dataGenerations')->dataGenerations->map(function ($dg) {
                /** @var DataGeneration $dataGeneration */
                $dataGeneration = $dg;

                return [
                    'from' => $dataGeneration->from,
                    'to' => $dataGeneration->to,
                    'sampling' => $dataGeneration->sampling,
                    'processing' => $dataGeneration->processing,
                    'reporting' => $dataGeneration->reporting,
                ];
            })->toArray();

            return [
                'id' => $deployment->id,
                'from' => $deployment->from,
                'to' => $deployment->to,
                'source_of_observation_id' => $deployment->source_of_observation_id,
                'distance_from_reference_surface' => $deployment->distance,
                'reference_surface_type_id' => $deployment->reference_surface_type_id,
                'application_areas' => $deployment->applicationAreas,
                'exposure_id' => $deployment->exposure_id,
                'configuration' => $deployment->configuration,
                'representativeness_id' => $deployment->representativeness_id,
                'measurement_leader' => $deployment->measurement_leader,
                'organization_id' => $deployment->organization_id,
                'is_near_real_time' => (int) $deployment->is_near_real_time,
                'near_real_time_url' => $deployment->near_real_time_url,
                'data_centre_id' => $deployment->data_centre_id,
                'data_communication_method_id' => $deployment->data_communication_method_id,
                'qaqc_schedule' => $deployment->qaqc_schedule,
                'maintenance_schedule' => $deployment->maintenance_schedule,
                'is_certified_observation' => (int) $deployment->is_certified_observation,
                'comments' => $deployment->comments,
                'photo' => $deployment->getMedia('deployment_photos'),
                'instrument' => $currentInstrument,
                'data_generation' => $dataGenerations,
            ];
        })->toArray();

        return response()->json($deployments);
    }

    public function deployment(Station $station, Observation $observation, Deployment $deployment): JsonResponse
    {
        return response()->json(new DeploymentResource($deployment));
    }

    public function instruments(Station $station, Observation $observation, Deployment $deployment): JsonResponse
    {
        /** @var Observation $currentObservation */
        $currentObservation = $station->observations->unique()->where('id', $observation->id)->first();
        /** @var Deployment $currentDeployment */
        $currentDeployment = $currentObservation->load('deployments')->deployments->where('id', $deployment->id)->first();
        /** @var Instrument $currentInstrument */
        $currentInstrument = $currentDeployment->load('instrument')->instrument;

        return response()->json(
            new InstrumentResource($currentInstrument->load(
                'manufacturer',
                'instrumentModel',
                'observingMethod',
                'observationPolarizationFrequencies',
                'telecommunicationFrequencies',
                'qualityAssuranceLogbooks',
                'maintenanceLogbooks',
                'operatingStatuses'
            ))
        );
    }

    public function dataGenerations(Station $station, Observation $observation, Deployment $deployment): JsonResponse
    {
        /** @var Observation $currentObservation */
        $currentObservation = $station->observations->unique()->where('id', $observation->id)->first();
        /** @var Deployment $currentDeployment */
        $currentDeployment = $currentObservation->load('deployments')->deployments->where('id', $deployment->id)->first();
        /** @var DataGeneration $currentDataGeneration */
        $currentDataGeneration = $currentDeployment->load('dataGenerations')->dataGenerations;

        return response()->json(
            DataGenerationResource::collection($currentDataGeneration->load(
                'sampling',
                'sampling.samplingStrategy',
                'sampling.intervalUnit',
                'sampling.periodUnit',
                'sampling.samplingProcedure',
                'sampling.sampleTreatment',
                'processing',
                'processing.intervalUnit',
                'processing.processingCentre',
                'reporting',
                'reporting.measurementUnit',
                'reporting.dataPolicy',
                'reporting.timelinessUnit',
                'reporting.levelOfData',
                'reporting.dataFormat',
                'reporting.referenceTime',
                'reporting.qualityFlagSystem',
                'reporting.timestampMeaning',
            ))
        );
    }
}
