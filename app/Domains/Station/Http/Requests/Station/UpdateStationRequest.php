<?php

declare(strict_types=1);

namespace App\Domains\Station\Http\Requests\Station;

use App\Support\Facades\ValidationHelper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStationRequest extends FormRequest
{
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
            'name' => 'sometimes|required|string',
            'identifier' => 'sometimes|required|string',
            'station_aliases' => 'present|array',
            'station_aliases.*.id' => 'nullable|int|int|exists:station_aliases,id',
            'station_aliases.*.name' => 'nullable|string|max:50',
            'date_established' => 'sometimes|required|date_format:Y-m-d',
            'date_closed' => 'nullable|date_format:Y-m-d',
            'station_type_id' => 'sometimes|required|int|exists:station_types,id',
            'station_local_type_id' => 'nullable|int|exists:station_local_types,id',
            'usage_type_id' => 'nullable|int|exists:usage_types,id',
            'station_usage' => 'present|array',
            'station_usage.*' => 'nullable|int|int|exists:stations,id',
            'station_coordinator' => 'present|array',
            'station_coordinator.*' => 'nullable|int|exists:stations,id',
            'country_territories.*.id' => 'nullable|int|exists:station_country,id',
            'country_territories.*.from' => 'sometimes|required|date_format:Y-m-d',
            'country_territories.*.country_id' => 'sometimes|required|int|exists:countries,id',
            'coordinates' => 'present|array',
            'coordinates.*.id' => 'nullable|int|exists:coordinates,id',
            'coordinates.*.latitude' => 'sometimes|required|numeric|between:-90,90',
            'coordinates.*.longitude' => 'sometimes|required|numeric|between:-180,180',
            'coordinates.*.station_elevation' => 'sometimes|required|numeric|max:20000',
            'coordinates.*.geopositioning_method_id' => 'sometimes|required|int|exists:geopositioning_methods,id',
            'coordinates.*.from' => 'sometimes|required|date_format:Y-m-d',
            'wmo_region_type_id' => 'sometimes|required|int|exists:wmo_region_types,id',
            'timezones' => 'present|array',
            'timezones.*.id' => 'nullable|int|exists:station_timezone,id',
            'timezones.*.timezone_id' => 'nullable|exists:timezones,id',
            'timezones.*.from' => 'nullable|date_format:Y-m-d',
            'supervising_organizations' => 'present|array',
            'supervising_organizations.*.id' => 'nullable|int|exists:station_supervising_organization,id',
            'supervising_organizations.*.organization_id' => 'nullable|exists:organizations,id',
            'supervising_organizations.*.from' => 'sometimes|required|date_format:Y-m-d',
            'supervising_organizations.*.to' => 'sometimes|required|date_format:Y-m-d',
            'station_url' => 'nullable|string',
            'other_url' => 'nullable|string',
            'site_descriptions' => 'present|array',
            'site_descriptions.*.id' => 'nullable|int|exists:station_site_descriptions,id',
            'site_descriptions.*.value' => 'nullable|string',
            'site_descriptions.*.from' => 'nullable|date_format:Y-m-d',
            'site_descriptions.*.to' => 'nullable|date_format:Y-m-d',
            'climate_zones' => 'present|array',
            'climate_zones.*.id' => 'nullable|int|exists:station_climate_zones,id',
            'climate_zones.*.climate_zone_id' => 'sometimes|required|int|exists:climate_zones,id',
            'climate_zones.*.from' => 'sometimes|required|date_format:Y-m-d',
            'predominant_surface_covers' => 'present|array',
            'predominant_surface_covers.*.id' => 'nullable|int|exists:station_surface_covers,id',
            'predominant_surface_covers.*.surface_cover_classification_id' => 'sometimes|required|int|exists:surface_cover_classifications,id',
            'predominant_surface_covers.*.surface_cover_id' => 'sometimes|required|int|exists:surface_cover_types,id',
            'predominant_surface_covers.*.from' => 'sometimes|required|date_format:Y-m-d',
            'surface_roughnesses' => 'present|array',
            'surface_roughnesses.*.id' => 'nullable|int|exists:station_surface_roughness_type,id',
            'surface_roughnesses.*.surface_roughness_id' => 'sometimes|required|int|exists:surface_roughness_types,id',
            'surface_roughnesses.*.from' => 'sometimes|required|date_format:Y-m-d',
            'topography_bathymetries' => 'present|array',
            'topography_bathymetries.*.id' => 'nullable|int|exists:station_topography_bathymetries,id',
            'topography_bathymetries.*.local_topography_id' => 'sometimes|required|int|exists:local_topographies,id',
            'topography_bathymetries.*.relative_elevation_id' => 'sometimes|required|int|exists:relative_elevations,id',
            'topography_bathymetries.*.topographic_context_id' => 'sometimes|required|int|exists:topographic_contexts,id',
            'topography_bathymetries.*.altitude_depth_id' => 'sometimes|required|int|exists:altitude_depths,id',
            'topography_bathymetries.*.from' => 'sometimes|required|date_format:Y-m-d',
            'populations' => 'present|array',
            'populations.*.id' => 'nullable|int|exists:station_populations,id',
            'populations.*.population_in_10km' => 'sometimes|required|numeric',
            'populations.*.population_in_50km' => 'sometimes|required|numeric',
            'populations.*.from' => 'sometimes|required|date_format:Y-m-d',
            'platform_event_logbooks' => 'present|array',
            'platform_event_logbooks.*.id' => 'nullable|int|exists:station_platform_event_logbooks,id',
            'platform_event_logbooks.*.from' => 'sometimes|required|date_format:Y-m-d',
            'platform_event_logbooks.*.to' => 'nullable|date_format:Y-m-d',
            'platform_event_logbooks.*.platform_event_id' => 'sometimes|required|int|exists:platform_events,id',
            'platform_event_logbooks.*.description' => 'nullable|string',
            'platform_event_logbooks.*.author' => 'nullable|string',
            'platform_event_logbooks.*.online_reference' => 'nullable|url',
            'photo_gallery.*.id' => 'nullable|int|exists:media,id',
            'photo_gallery.*.photo' => 'sometimes|required|max:2048|image',
            'photo_gallery.*.caption' => 'nullable|string',
            'photo_gallery.*.date_taken' => 'nullable|date_format:Y-m-d',
            'photo_gallery.*.direction_of_view_id' => 'nullable|exists:direction_of_views,id',
            'photo_gallery.*.angle_of_view_id' => 'nullable|exists:angle_of_views,id',
            'photo_gallery.*.owner' => 'nullable|string',
            'photo_gallery.*.is_entitled' => 'nullable|boolean',
            'photo_gallery.*.is_agreed' => 'nullable|boolean',
            'address' => 'nullable|string',
            'postal_code_id' => 'nullable|int|exists:postal_codes,id',
            'village_id' => 'nullable|int|exists:villages,id',
            'district_id' => 'nullable|int|exists:districts,id',
            'city_id' => 'nullable|int|exists:cities,id',
            'province_id' => 'nullable|int|exists:provinces,id',
            'program_network_affiliations' => 'present|array',
            'program_network_affiliations.*.id' => 'nullable|int|exists:programs,id',
            'program_network_affiliations.*.program_type_id' => 'sometimes|required|int|exists:program_types,id',
            'program_network_affiliations.*.program_specific_identifier' => 'nullable|string',
            'program_network_affiliations.*.declared_statuses.*.id' => 'nullable|int|exists:program_statuses,id',
            'program_network_affiliations.*.declared_statuses.*.declared_status_id' => 'sometimes|required|int|exists:declared_statuses,id',
            'program_network_affiliations.*.declared_statuses.*.from' => 'nullable|date_format:Y-m-d',
            'program_network_affiliations.*.declared_statuses.*.to' => 'nullable|date_format:Y-m-d',
            'observations.*.id' => 'nullable|int|exists:observations,id',
            'observations.*.observed_variable_id' => 'sometimes|required|int|exists:observed_variables,id',
            'observations.*.geometry_id' => 'sometimes|required|int|exists:geometries,id',
            'observations.*.programs.*.id' => 'sometimes|required|int|exists:programs,id',
            'observations.*.observed_since' => 'nullable|date_format:Y-m-d',
            'observations.*.observing_method_id' => 'nullable|int|exists:observing_methods,id',
            'observations.*.deployments.*.id' => 'nullable|int|exists:deployments,id',
            'observations.*.deployments.*.from' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.to' => 'nullable|date_format:Y-m-d',
            'observations.*.deployments.*.source_of_observation_id' => 'sometimes|required|int|exists:source_of_observations,id',
            'observations.*.deployments.*.distance_from_reference_surface' => 'sometimes|required|numeric',
            'observations.*.deployments.*.reference_surface_type_id' => 'sometimes|required|int|exists:reference_surface_types,id',
            'observations.*.deployments.*.application_areas.*' => 'nullable|int|exists:application_areas,id',
            'observations.*.deployments.*.exposure_id' => 'sometimes|required|int|exists:exposures,id',
            'observations.*.deployments.*.configuration' => 'nullable|string',
            'observations.*.deployments.*.representativeness_id' => 'nullable|int|exists:representativenesses,id',
            'observations.*.deployments.*.measurement_leader' => 'nullable|int|exists:users,id',
            'observations.*.deployments.*.organization_id' => 'nullable|int|exists:organizations,id',
            'observations.*.deployments.*.is_near_real_time' => 'nullable|boolean',
            'observations.*.deployments.*.near_real_time_url' => 'nullable|url',
            'observations.*.deployments.*.data_centre_id' => 'nullable|int|exists:data_centres,id',
            'observations.*.deployments.*.data_urls.*' => 'nullable|url',
            'observations.*.deployments.*.data_communication_method_id' => 'nullable|int|exists:data_communication_methods,id',
            'observations.*.deployments.*.qaqc_schedule' => 'nullable|string',
            'observations.*.deployments.*.maintenance_schedule' => 'nullable|string',
            'observations.*.deployments.*.is_certified_observation' => 'nullable|boolean',
            'observations.*.deployments.*.comments' => 'nullable|string',
            'observations.*.deployments.*.photos.*.photo' => 'sometimes|required|max:2048|image',
            'observations.*.deployments.*.photos.*.caption' => 'sometimes|required|string',
            'observations.*.deployments.*.photos.*.date_taken' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.photos.*.direction_of_view_id' => 'sometimes|required|int|exists:direction_of_views,id',
            'observations.*.deployments.*.photos.*.angle_of_view_id' => 'sometimes|required|int|exists:angle_of_views,id',
            'observations.*.deployments.*.photos.*.owner' => 'sometimes|required|string',
            'observations.*.deployments.*.is_entitled' => 'nullable|boolean',
            'observations.*.deployments.*.is_agreed' => 'nullable|boolean',
            'observations.*.deployments.*.instrument.id' => 'nullable|int|exists:instruments,id',
            'observations.*.deployments.*.instrument.manufacturer_id' => 'nullable|int|exists:manufacturers,id',
            'observations.*.deployments.*.instrument.instrument_model_id' => 'nullable|int|exists:instrument_models,id',
            'observations.*.deployments.*.instrument.serial_number' => 'nullable|alpha_num',
            'observations.*.deployments.*.instrument.observing_method_id' => 'sometimes|required|int|exists:observing_methods,id',
            'observations.*.deployments.*.instrument.method_details' => 'nullable|string',
            'observations.*.deployments.*.instrument.method_comments' => 'nullable|string',
            'observations.*.deployments.*.instrument.coordinates.*.id' => 'nullable|int|exists:coordinates,id',
            'observations.*.deployments.*.instrument.coordinates.*.latitude' => 'sometimes|required|numeric|between:-90,90',
            'observations.*.deployments.*.instrument.coordinates.*.longitude' => 'sometimes|required|numeric|between:-180,180',
            'observations.*.deployments.*.instrument.coordinates.*.station_elevation' => 'sometimes|required|numeric|max:20000',
            'observations.*.deployments.*.instrument.coordinates.*.geopositioning_method_id' => 'sometimes|required|int|exists:geopositioning_methods,id',
            'observations.*.deployments.*.instrument.coordinates.*.from' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.instrument.operating_statuses.*.id' => 'nullable|exists:instrument_operating_status,id',
            'observations.*.deployments.*.instrument.operating_statuses.*.instrument_operating_status_id' => 'sometimes|required|int|exists:operating_statuses,id',
            'observations.*.deployments.*.instrument.operating_statuses.*.from' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.instrument.operating_statuses.*.to' => 'nullable|date_format:Y-m-d',
            'observations.*.deployments.*.instrument.firmware_version' => 'nullable|string',
            'observations.*.deployments.*.instrument.instrument_specifications.observable_range' => 'nullable|string',
            'observations.*.deployments.*.instrument.instrument_specifications.relative_uncertainty' => 'nullable|string',
            'observations.*.deployments.*.instrument.instrument_specifications.absolute_uncertainty' => 'nullable|string',
            'observations.*.deployments.*.instrument.instrument_specifications.drift_per_unit_time' => 'nullable|integer|min:0|max:100',
            'observations.*.deployments.*.instrument.instrument_specifications.specification_url' => 'nullable|url',
            'observations.*.deployments.*.instrument.instrument_specifications.uncertainty_evaluation_procedure' => 'nullable|int|exists:uncertainty_estimate_procedures,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.id' => 'nullable|integer|exists:observation_polarization_frequencies,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.use_of_frequency' => 'sometimes|required|int|exists:frequency_types,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.frequency' => 'sometimes|required|numeric',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.frequency_unit_id' => 'sometimes|required|int|exists:frequency_units,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.bandwidth' => 'nullable|numeric',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.bandwidth_unit_id' => 'nullable|int|exists:frequency_units,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.transmission_mode_id' => 'nullable|int|exists:transmission_modes,id',
            'observations.*.deployments.*.instrument.observation_frequency_and_polarization.*.polarization_id' => 'nullable|int|exists:polarizations,id',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.id' => 'nullable|integer|exists:telecommunication_frequencies,id',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.use_of_frequency' => 'sometimes|required|int|exists:frequency_types,id',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.frequency' => 'sometimes|required|numeric',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.frequency_unit_id' => 'sometimes|required|int|exists:frequency_units,id',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.bandwidth' => 'nullable|numeric',
            'observations.*.deployments.*.instrument.telecommunication_frequencies.*.bandwidth_unit_id' => 'nullable|int|exists:frequency_units,id',
            'observations.*.deployments.*.instrument.comments' => 'nullable|string',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.id' => 'nullable|integer|exists:maintenance_logbooks,id',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.maintenance_date' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.maintenance_party' => 'nullable|int|exists:organizations,id',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.individual' => 'nullable|string',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.description' => 'sometimes|required|string',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.author' => 'nullable|string',
            'observations.*.deployments.*.instrument.maintenance_logbooks.*.documentation_url' => 'nullable|url',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.id' => 'nullable|integer|exists:quality_assurance_logbooks,id',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.location_id' => 'sometimes|required|int|exists:control_locations,id',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.activity_date' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.standard_type_id' => 'sometimes|required|int|exists:control_standards,id',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.standard_name' => 'nullable|string',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.standard_serial_number' => 'nullable|string',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.activity_result_id' => 'nullable|int|exists:instrument_control_results,id',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.documentation_url' => 'nullable|url',
            'observations.*.deployments.*.instrument.quality_assurance_logbooks.*.author' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.id' => 'nullable|integer|exists:data_generations,id',
            'observations.*.deployments.*.data_generation.*.from' => 'sometimes|required|date_format:Y-m-d',
            'observations.*.deployments.*.data_generation.*.to' => 'nullable|date_format:Y-m-d',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_strategy_id' => 'nullable|int|exists:sampling_strategies,id',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_interval' => 'nullable|numeric',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_interval_unit_id' => 'nullable|int|exists:interval_units,id',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_period' => 'nullable|numeric',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_period_unit' => 'nullable|int|exists:interval_units,id',
            'observations.*.deployments.*.data_generation.*.sampling.spatial_sampling_resolution' => 'nullable|numeric',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_procedure_id' => 'nullable|int|exists:sampling_procedures,id',
            'observations.*.deployments.*.data_generation.*.sampling.sampling_procedure_description' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.sampling.sample_treatment_id' => 'nullable|int|exists:sample_treatments,id',
            'observations.*.deployments.*.data_generation.*.processing.aggregation_period' => 'nullable|numeric',
            'observations.*.deployments.*.data_generation.*.processing.interval_unit_id' => 'nullable|int|exists:interval_units,id',
            'observations.*.deployments.*.data_generation.*.processing.data_processing_method' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.processing.software_version' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.processing.software_repository_url' => 'nullable|url',
            'observations.*.deployments.*.data_generation.*.processing.processing_centre' => 'nullable|int|exists:organizations,id',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.is_used_for_international_reporting' => 'nullable|boolean',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.reporting_interval' => 'sometimes|required|integer',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.time.from' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.time.to' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.day.from' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.day.to' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.month.from' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.period_of_reporting.month.to' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.schedule.diurnal_base_time' => 'sometimes|required|date_format:H:i',
            'observations.*.deployments.*.data_generation.*.reporting.observation_count' => 'nullable|integer',
            'observations.*.deployments.*.data_generation.*.reporting.measurement_unit_id' => 'sometimes|required|int|exists:measurement_units,id',
            'observations.*.deployments.*.data_generation.*.reporting.data_policy_id' => 'sometimes|required|int|exists:data_policies,id',
            'observations.*.deployments.*.data_generation.*.reporting.spatial_reporting_interval' => 'sometimes|required|integer',
            'observations.*.deployments.*.data_generation.*.reporting.timeliness' => 'nullable|integer',
            'observations.*.deployments.*.data_generation.*.reporting.timeliness_unit' => 'nullable|int|exists:interval_units,id',
            'observations.*.deployments.*.data_generation.*.reporting.numerical_resolution' => 'nullable|integer',
            'observations.*.deployments.*.data_generation.*.reporting.level_of_data_id' => 'nullable|int|exists:level_of_data,id',
            'observations.*.deployments.*.data_generation.*.reporting.data_format_id' => 'nullable|int|exists:data_formats,id',
            'observations.*.deployments.*.data_generation.*.reporting.data_format_version' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.reporting.reference_datum' => 'sometimes|required|string',
            'observations.*.deployments.*.data_generation.*.reporting.reference_time_id' => 'nullable|int|exists:reference_times,id',
            'observations.*.deployments.*.data_generation.*.reporting.is_traceable' => 'nullable|boolean',
            'observations.*.deployments.*.data_generation.*.reporting.quality_flag_system_id' => 'nullable|int|exists:quality_flag_systems,id',
            'observations.*.deployments.*.data_generation.*.reporting.is_primary' => 'nullable|boolean',
            'observations.*.deployments.*.data_generation.*.reporting.timestamp_meaning_id' => 'sometimes|required|int|exists:timestamp_meanings,id',
            'observations.*.deployments.*.data_generation.*.reporting.attribution.title_of_work' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.reporting.attribution.attribution_url' => 'nullable|url',
            'observations.*.deployments.*.data_generation.*.reporting.attribution.originator_of_work' => 'nullable|string',
            'observations.*.deployments.*.data_generation.*.reporting.attribution.source_work_url' => 'nullable|url',
            'contacts.*.id' => 'nullable|int|exists:contacts,id',
            'contacts.*.user_id' => 'nullable|string',
            'contacts.*.station_roles' => 'nullable|string',
            'bibliographic_references.id' => 'nullable|int|exists:bibliographies,id',
            'bibliographic_references.bibtex' => 'nullable|string',
            'bibliographic_references.author' => 'nullable|string',
            'bibliographic_references.year' => 'nullable|date_format:Y',
            'documents.*.id' => 'nullable|int|exists:media,id',
            'documents.*.document' => 'nullable|file',
            'documents.*.title' => 'nullable|string',
            'documents.*.author' => 'nullable|string',
            'documents.*.description' => 'nullable|string',
            'documents.*.date' => 'nullable|date_format:Y-m-d',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        $toBeMerged = [];

        if (array_key_exists('date_established', $this->request->all())) {
            $toBeMerged['date_established'] = $this->input('date_established') !== null ? ValidationHelper::parseDate($this->input('date_established')) : null;
        }

        if (array_key_exists('date_closed', $this->request->all())) {
            $toBeMerged['date_closed'] = $this->input('date_closed') !== null ? ValidationHelper::parseDate($this->input('date_closed')) : null;
        }

        if (array_key_exists('station_aliases', $this->request->all())) {
            $toBeMerged['station_aliases'] = ValidationHelper::stringToJson($this->input('station_aliases'));
        }

        if (array_key_exists('station_usage', $this->request->all())) {
            $toBeMerged['station_usage'] = [];
            $stationUsages = ValidationHelper::stringToJson($this->input('station_usage'));

            foreach ($stationUsages as $stationUsage) {
                array_push($toBeMerged['station_usage'], $stationUsage['station_usage_id']);
            }
        }

        if (array_key_exists('country_territories', $this->request->all())) {
            $toBeMerged['country_territories'] = ValidationHelper::parseRequest($this->input('country_territories'));
        }

        if (array_key_exists('station_coordinator', $this->request->all())) {
            $toBeMerged['station_coordinator'] = ValidationHelper::stringToJson($this->input('station_coordinator'));
        }

        if (
            array_key_exists('coordinates', $this->request->all()) &&
            ! empty($this->input('coordinates'))
        ) {
            $toBeMerged['coordinates'] = ValidationHelper::parseRequest($this->input('coordinates'));
        }

        if (array_key_exists('climate_zones', $this->request->all())) {
            $toBeMerged['climate_zones'] = ValidationHelper::parseRequest($this->input('climate_zones'));
        }

        if (array_key_exists('timezones', $this->request->all())) {
            $toBeMerged['timezones'] = ValidationHelper::parseRequest($this->input('timezones'));
        }

        if (array_key_exists('supervising_organizations', $this->request->all())) {
            $toBeMerged['supervising_organizations'] = ValidationHelper::parseRequest($this->input('supervising_organizations'));
        }

        if (array_key_exists('site_descriptions', $this->request->all())) {
            $toBeMerged['site_descriptions'] = ValidationHelper::parseRequest($this->input('site_descriptions'));
        }

        if (array_key_exists('predominant_surface_covers', $this->request->all())) {
            $toBeMerged['predominant_surface_covers'] = ValidationHelper::parseRequest($this->input('predominant_surface_covers'));
        }

        if (array_key_exists('surface_roughnesses', $this->request->all())) {
            $toBeMerged['surface_roughnesses'] = ValidationHelper::parseRequest($this->input('surface_roughnesses'));
        }

        if (array_key_exists('topography_bathymetries', $this->request->all())) {
            $toBeMerged['topography_bathymetries'] = ValidationHelper::parseRequest($this->input('topography_bathymetries'));
        }

        if (array_key_exists('populations', $this->request->all())) {
            $toBeMerged['populations'] = ValidationHelper::parseRequest($this->input('populations'));
        }

        if (array_key_exists('platform_event_logbooks', $this->request->all())) {
            $toBeMerged['platform_event_logbooks'] = ValidationHelper::parseRequest($this->input('platform_event_logbooks'));
        }

        if (array_key_exists('program_network_affiliations', $this->request->all())) {
            $toBeMerged['program_network_affiliations'] = ValidationHelper::parseRequest($this->input('program_network_affiliations'));
        }

        if (array_key_exists('alamat', $this->request->all())) {
            $toBeMerged['address'] = $this->input('alamat');
        }

        if (array_key_exists('provinsi', $this->request->all())) {
            $toBeMerged['province'] = intval($this->input('provinsi'));
        }

        if (array_key_exists('kota', $this->request->all())) {
            $toBeMerged['city_id'] = intval($this->input('kota'));
        }

        if (array_key_exists('kelurahan', $this->request->all())) {
            $toBeMerged['village'] = intval($this->input('kelurahan'));
        }

        if (array_key_exists('kodepos', $this->request->all())) {
            $toBeMerged['postal_code'] = intval($this->input('kodepos'));
        }

        if (array_key_exists('photo_gallery', $this->request->all())) {
            $toBeMerged['photo_gallery'] = ValidationHelper::parseRequest($this->input('photo_gallery'));
        }

        if (array_key_exists('observations', $this->request->all())) {
            $toBeMerged['observations'] = ValidationHelper::parseRequest($this->input('observations'));
        }

        if (array_key_exists('bibliographic_references', $this->request->all())) {
            $toBeMerged['bibliographic_references'] = ValidationHelper::stringToJson($this->input('bibliographic_references'));
        }

        if (array_key_exists('documents', $this->request->all())) {
            $toBeMerged['documents'] = ValidationHelper::stringToJson($this->input('documents'));
        }

        $this->merge($toBeMerged);
    }
}
