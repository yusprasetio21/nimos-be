<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('station_characteristics_general_info', function ($table) {
            $table->foreign('station_type')->references('id')->on('station_types');
            // $table->foreign('region')->references('id')->on('region_types');
            // $table->foreign('provinsi')->references('id')->on('provinces');
            // $table->foreign('kabupaten')->references('id')->on('kabupaten_type');
            // $table->foreign('kecamatan')->references('id')->on('kecamatan_type');
            // $table->foreign('kelurahan')->references('id')->on('kelurahan_type');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_alias', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_country', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('name')->references('id')->on('country_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_coordinates', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('geopos_method')->references('id')->on('geopos_method_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_timezone', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_suporg', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            // $table->foreign('name')->references('id')->on('organization_type');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_site_desc', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_climate_zone', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('zone')->references('id')->on('clim_zone_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_predominant_surface_cover', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('surface_cover_classification')->references('id')->on('surf_cover_class_types');
            // $table->foreign('surface_cover')->references('id')->on('surf_cover_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_surface_roughness', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('surface_roughness')->references('id')->on('surf_roughness_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_topography_bathymetry', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('local_topo')->references('id')->on('local_topo_types');
            $table->foreign('rel_elevation')->references('id')->on('rel_elevation_types');
            $table->foreign('topo_context')->references('id')->on('topo_context_types');
            $table->foreign('altitude_depth')->references('id')->on('altitude_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_population_in_10km_50km_thousands', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_station_platform_event_logbook', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('event')->references('id')->on('station_event_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_photo', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('direction')->references('id')->on('photo_direction_types');
            $table->foreign('angle_of_view')->references('id')->on('focal_length_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_geof_hierarchy', function ($table) {
            $table->foreign('station_code_supervisor')->references('id')->on('station_characteristics_general_info_geof');
            $table->foreign('station_code')->references('id')->on('station_characteristics_general_info_geof');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_general_info_geof', function ($table) {
            $table->foreign('id_station_scgi')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_info_geografis_sumber_gangguan', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_network_aff', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('network')->references('id')->on('network_aff_types');
            $table->foreign('affiliation_status')->references('id')->on('aff_status_types');
            $table->foreign('declared_status')->references('id')->on('decl_status_types');
            $table->foreign('assessed_status')->references('id')->on('operating_statuses');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_network_aff_hist', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('network')->references('id')->on('station_characteristics_network_aff');
            $table->foreign('declared_status')->references('id')->on('decl_status_types');
            $table->foreign('type')->references('id')->on('operating_statuses');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('station_characteristics_network_aff_geof', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info_geof');
            $table->foreign('network')->references('id')->on('network_aff_geof_type');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('network_aff_geof_type', function ($table) {
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('observation', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('path')->references('id')->on('observation_parameters');
            $table->foreign('geometry')->references('id')->on('geometry_types');
            $table->foreign('obs_method')->references('id')->on('obs_method_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('observation_network_aff', function ($table) {
            $table->foreign('id_station')->references('id')->on('observation');
            $table->foreign('path')->references('id')->on('observation');
            $table->foreign('network')->references('id')->on('station_characteristics_network_aff');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('deployment', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('path')->references('id')->on('observation');
            $table->foreign('deploy_general_info')->references('id')->on('deploy_geninfo_ref');
            $table->foreign('instrument_characteristics')->references('id')->on('inst_charc_ref');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('deploy_geninfo_ref_photo', function ($table) {
            $table->foreign('id_deploy_geninfo_ref')->references('id')->on('deploy_geninfo_ref');
            $table->foreign('direction')->references('id')->on('photo_direction_types');
            $table->foreign('angle_of_view')->references('id')->on('focal_length_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('deploy_geninfo_ref_application_area', function ($table) {
            $table->foreign('id_deploy_geninfo_ref')->references('id')->on('deploy_geninfo_ref');
            // $table->foreign('id_application_area')->references('id')->on('application_area_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('deploy_geninfo_ref_data_url', function ($table) {
            $table->foreign('id_deploy_geninfo_ref')->references('id')->on('deploy_geninfo_ref');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('deploy_geninfo_ref', function ($table) {
            $table->foreign('source_obs')->references('id')->on('deploy_geninfo_ref');
            $table->foreign('type_of_reference_surface')->references('id')->on('reference_surface_types');
            $table->foreign('exposure_of_instrument')->references('id')->on('exposures');
            $table->foreign('representativeness_of_obs')->references('id')->on('representativenesses');
            $table->foreign('measurement_leader')->references('id')->on('measurement_lead');
            $table->foreign('organization')->references('id')->on('organization');
            $table->foreign('data_centre')->references('id')->on('data_centres');
            $table->foreign('data_communication_method')->references('id')->on('data_communication_methods');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('inst_charc_ref', function ($table) {
            // $table->foreign('manufacturer')->references('id')->on('manufacturer');
            // $table->foreign('model')->references('id')->on('instrument_model');
            $table->foreign('obs_method')->references('id')->on('obs_method_types');
            $table->foreign('instspec_uncertainty_eval_proc')->references('id')->on('uncertainty_eval_procs');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('inst_charc_coordinates', function ($table) {
            $table->foreign('geopos_method')->references('id')->on('geopos_method_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('instrument_operating_status', function ($table) {
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('freq_obs_freq_polarization', function ($table) {
            $table->foreign('id_inst_charc_ref')->references('id')->on('inst_charc_ref');
            $table->foreign('use_of_freq')->references('id')->on('use_of_freq_types');
            $table->foreign('frequency_unit')->references('id')->on('freq_unit_types');
            $table->foreign('bandwidth_unit')->references('id')->on('freq_unit_types');
            $table->foreign('transmission_mode')->references('id')->on('transmission_modes');
            $table->foreign('polarization')->references('id')->on('polarizations');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('freq_telco_freq', function ($table) {
            $table->foreign('id_inst_charc_ref')->references('id')->on('inst_charc_ref');
            $table->foreign('use_of_freq')->references('id')->on('use_of_freq_types');
            $table->foreign('frequency_unit')->references('id')->on('freq_unit_types');
            $table->foreign('bandwidth_unit')->references('id')->on('freq_unit_types');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('maintenance_logbook', function ($table) {
            $table->foreign('id_inst_charc_ref')->references('id')->on('inst_charc_ref');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('quality_assurance_logbook', function ($table) {
            $table->foreign('id_inst_charc_ref')->references('id')->on('inst_charc_ref');
            $table->foreign('location')->references('id')->on('control_locations');
            $table->foreign('standard_type')->references('id')->on('control_standards');
            $table->foreign('activity_result')->references('id')->on('instrument_control_results');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('data_generations', function ($table) {
            $table->foreign('sampling_id')->references('id')->on('samplings');
            $table->foreign('processing_id')->references('id')->on('processings');
            $table->foreign('reporting_id')->references('id')->on('reportings');
        });

        Schema::table('samplings', function ($table) {
            $table->foreign('sampling_strategy_id')->references('id')->on('sampling_strategies');
            $table->foreign('interval_unit_id')->references('id')->on('interval_units');
            $table->foreign('period_unit')->references('id')->on('interval_units');
            $table->foreign('sampling_procedure_id')->references('id')->on('sampling_procedures');
            $table->foreign('sample_treatment_id')->references('id')->on('sample_treatments');
        });

        Schema::table('processings', function ($table) {
            $table->foreign('interval_unit_id')->references('id')->on('interval_units');
        });

        Schema::table('reportings', function ($table) {
            $table->foreign('measurement_unit_id')->references('id')->on('measurement_units');
            $table->foreign('data_policy_id')->references('id')->on('data_policies');
            $table->foreign('timeliness_unit')->references('id')->on('interval_units');
            $table->foreign('level_of_data_id')->references('id')->on('level_of_data');
            $table->foreign('data_format_id')->references('id')->on('data_formats');
            $table->foreign('reference_time_id')->references('id')->on('reference_times');
            $table->foreign('quality_flag_system_id')->references('id')->on('quality_flag_systems');
            $table->foreign('timestamp_meaning_id')->references('id')->on('timestamp_meanings');
        });

        Schema::table('contacts', function ($table) {
            $table->foreign('user_email')->references('id')->on('users');
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });

        Schema::table('bibliography', function ($table) {
            $table->foreign('id_station')->references('id')->on('station_characteristics_general_info');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('station_characteristics_general_info', function($table) {
        // // $table->dropForeign('station_characteristics_general_info_station_type_foreign');
        // $table->dropForeign(['station_type']);
        // $table->dropForeign(['created_by']);
        // $table->dropForeign(['updated_by']);
        // });
    }
};
