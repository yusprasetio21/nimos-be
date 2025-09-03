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
        Schema::disableForeignKeyConstraints();
        Schema::rename('station_characteristics_alias', 'station_aliases');
        Schema::table('station_aliases', function ($table) {
            $table->dropForeign('station_characteristics_alias_id_station_foreign');
            $table->dropForeign('station_characteristics_alias_created_by_foreign');
            $table->dropForeign('station_characteristics_alias_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_aliases', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('clim_zone_types', 'climate_zones');
        Schema::rename('station_characteristics_climate_zone', 'station_climate_zones'); // Pivot
        Schema::table('station_climate_zones', function ($table) {
            $table->dropForeign('station_characteristics_climate_zone_id_station_foreign');
            $table->dropForeign('station_characteristics_climate_zone_zone_foreign');
            $table->dropForeign('station_characteristics_climate_zone_created_by_foreign');
            $table->dropForeign('station_characteristics_climate_zone_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by', 'zone', 'date_created', 'last_updated']);
        });
        Schema::table('station_climate_zones', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('climate_zone_id')->constrained('climate_zones')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::dropIfExists('station_characteristics_coordinates');
        Schema::rename('station_characteristics_country', 'station_country'); // Pivot
        Schema::table('station_country', function ($table) {
            $table->dropForeign('station_characteristics_country_id_station_foreign');
            $table->dropForeign('station_characteristics_country_name_foreign');
            $table->dropForeign('station_characteristics_country_created_by_foreign');
            $table->dropForeign('station_characteristics_country_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('name');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_country', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('country_id')->constrained('countries')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_general_info_geof', 'station_geophysics');
        Schema::table('station_geophysics', function ($table) {
            $table->dropForeign('station_characteristics_general_info_geof_id_station_scgi_forei');
            $table->dropForeign('station_characteristics_general_info_geof_created_by_foreign');
            $table->dropForeign('station_characteristics_general_info_geof_updated_by_foreign');
            $table->dropColumn(['station_code', 'created_by', 'updated_by', 'id_station_scgi']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_geophysics', function ($table) {
            $table->string('station_code');
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::dropIfExists('station_characteristics_geof_hierarchy');
        Schema::rename('station_characteristics_info_geografis_sumber_gangguan', 'station_source_of_disturbances');
        Schema::table('station_source_of_disturbances', function ($table) {
            $table->dropForeign('station_characteristics_info_geografis_sumber_gangguan_id_stati');
            $table->dropForeign('station_characteristics_info_geografis_sumber_gangguan_created_');
            $table->dropForeign('station_characteristics_info_geografis_sumber_gangguan_updated_');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_source_of_disturbances', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('network_aff_types', 'network_affiliation_types');
        Schema::table('network_affiliation_types', function ($table) {
            $table->string('notation')->nullable()->change();
            $table->string('path')->nullable()->change();
            $table->json('description')->nullable()->change();
        });
        Schema::rename('aff_status_types', 'affiliation_statuses');
        Schema::table('affiliation_statuses', function ($table) {
            $table->json('description')->nullable()->change();
        });
        Schema::rename('decl_status_types', 'declared_statuses');
        Schema::table('declared_statuses', function ($table) {
            $table->string('notation')->nullable()->change();
            $table->json('description')->nullable()->change();
        });
        Schema::table('operating_statuses', function ($table) {
            $table->dropColumn('description');
        });
        Schema::table('operating_statuses', function ($table) {
            $table->json('description')->nullable();
        });
        Schema::rename('station_characteristics_network_aff', 'station_network_affiliations');
        Schema::table('station_network_affiliations', function ($table) {
            $table->dropForeign('station_characteristics_network_aff_id_station_foreign');
            $table->dropForeign('station_characteristics_network_aff_network_foreign');
            $table->dropForeign('station_characteristics_network_aff_affiliation_status_foreign');
            $table->dropForeign('station_characteristics_network_aff_declared_status_foreign');
            $table->dropForeign('station_characteristics_network_aff_assessed_status_foreign');
            $table->dropForeign('station_characteristics_network_aff_created_by_foreign');
            $table->dropForeign('station_characteristics_network_aff_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('network');
            $table->dropColumn('affiliation_status');
            $table->dropColumn('declared_status');
            $table->dropColumn('assessed_status');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_network_affiliations', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('network_affiliation_type_id')->nullable()->constrained('network_affiliation_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('affiliation_status_id')->nullable()->constrained('affiliation_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('declared_status_type_id')->nullable()->constrained('declared_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('assessed_status_type_id')->nullable()->constrained('operating_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('network_aff_geof_type', 'network_affiliation_geophysic_types');
        Schema::table('network_affiliation_geophysic_types', function ($table) {
            $table->dropForeign('network_aff_geof_type_created_by_foreign');
            $table->dropForeign('network_aff_geof_type_updated_by_foreign');
            $table->dropColumn(['created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('network_affiliation_geophysic_types', function ($table) {
            $table->string('description')->nullable()->change();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_network_aff_geof', 'station_network_affiliate_geophysics');
        Schema::table('station_network_affiliate_geophysics', function ($table) {
            $table->dropForeign('station_characteristics_network_aff_geof_id_station_foreign');
            $table->dropForeign('station_characteristics_network_aff_geof_network_foreign');
            $table->dropForeign('station_characteristics_network_aff_geof_created_by_foreign');
            $table->dropForeign('station_characteristics_network_aff_geof_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('network');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_network_affiliate_geophysics', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('network_affiliation_geophysic_type_id')->nullable()->constrained('network_affiliation_geophysic_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_network_aff_hist', 'station_network_affiliate_histories');
        Schema::table('station_network_affiliate_histories', function ($table) {
            $table->dropForeign('station_characteristics_network_aff_hist_created_by_foreign');
            $table->dropForeign('station_characteristics_network_aff_hist_declared_status_foreig');
            $table->dropForeign('station_characteristics_network_aff_hist_id_station_foreign');
            $table->dropForeign('station_characteristics_network_aff_hist_network_foreign');
            $table->dropForeign('station_characteristics_network_aff_hist_type_foreign');
            $table->dropForeign('station_characteristics_network_aff_hist_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('network');
            $table->dropColumn('declared_status');
            $table->dropColumn('type');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_network_affiliate_histories', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable()->change();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_network_affiliation_id')->constrained('station_network_affiliations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('declared_status_type_id')->nullable()->constrained('declared_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('assessed_status_type_id')->nullable()->constrained('operating_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::dropIfExists('station_characteristics_photo');
        Schema::rename('station_characteristics_population_in_10km_50km_thousands', 'station_populations');
        Schema::table('station_populations', function ($table) {
            $table->dropForeign('station_characteristics_population_in_10km_50km_thousands_creat');
            $table->dropForeign('station_characteristics_population_in_10km_50km_thousands_id_st');
            $table->dropForeign('station_characteristics_population_in_10km_50km_thousands_updat');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_populations', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_predominant_surface_cover', 'station_surface_covers');
        Schema::table('station_surface_covers', function ($table) {
            $table->dropForeign('station_characteristics_predominant_surface_cover_created_by_fo');
            $table->dropForeign('station_characteristics_predominant_surface_cover_id_station_fo');
            $table->dropForeign('station_characteristics_predominant_surface_cover_surface_cover');
            $table->dropForeign('station_characteristics_predominant_surface_cover_updated_by_fo');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('surface_cover_classification');
            $table->dropColumn('surface_cover');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::dropIfExists('surf_cover_class_types');
        Schema::dropIfExists('surf_cover_types');
        Schema::table('station_surface_covers', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('surface_cover_classification_id')->nullable()->constrained('surface_cover_classifications')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('surface_cover_type_id')->nullable()->constrained('surface_cover_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_site_desc', 'station_site_descriptions');
        Schema::table('station_site_descriptions', function ($table) {
            $table->dropForeign('station_characteristics_site_desc_created_by_foreign');
            $table->dropForeign('station_characteristics_site_desc_id_station_foreign');
            $table->dropForeign('station_characteristics_site_desc_updated_by_foreign');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_site_descriptions', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_station_platform_event_logbook', 'station_platform_event_logbooks');
        Schema::table('station_platform_event_logbooks', function ($table) {
            $table->dropForeign('station_characteristics_station_platform_event_logbook_created_');
            $table->dropForeign('station_characteristics_station_platform_event_logbook_event_fo');
            $table->dropForeign('station_characteristics_station_platform_event_logbook_id_stati');
            $table->dropForeign('station_characteristics_station_platform_event_logbook_updated_');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('event');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_platform_event_logbooks', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable()->change();
            $table->string('description')->nullable()->change();
            $table->string('author')->nullable()->change();
            $table->string('online_ref')->nullable()->change();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('station_event_type_id')->nullable()->constrained('station_event_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_suporg', 'station_supervising_organization'); // Pivot
        Schema::table('station_supervising_organization', function ($table) {
            $table->dropForeign('station_characteristics_suporg_created_by_foreign');
            $table->dropForeign('station_characteristics_suporg_id_station_foreign');
            $table->dropForeign('station_characteristics_suporg_updated_by_foreign');
            $table->dropColumn(['name', 'id_station', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_supervising_organization', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('supervising_organization_id')->constrained('organizations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('surf_roughness_types', 'surface_roughness_types');
        Schema::rename('station_characteristics_surface_roughness', 'station_surface_roughness_type'); // Pivot
        Schema::table('station_surface_roughness_type', function ($table) {
            $table->dropForeign('station_characteristics_surface_roughness_created_by_foreign');
            $table->dropForeign('station_characteristics_surface_roughness_id_station_foreign');
            $table->dropForeign('station_characteristics_surface_roughness_surface_roughness_for');
            $table->dropForeign('station_characteristics_surface_roughness_updated_by_foreign');
            $table->dropColumn(['id_station', 'surface_roughness', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_surface_roughness_type', function ($table) {
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('surface_roughness_type_id')->constrained('surface_roughness_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_timezone', 'station_timezone'); // Pivot
        Schema::table('station_timezone', function ($table) {
            $table->dropForeign('station_characteristics_timezone_created_by_foreign');
            $table->dropForeign('station_characteristics_timezone_id_station_foreign');
            $table->dropForeign('station_characteristics_timezone_updated_by_foreign');
            $table->dropColumn(['id_station', 'timezone', 'created_by', 'updated_by']);
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_timezone', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('timezone_id')->constrained('timezones')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::rename('station_characteristics_topography_bathymetry', 'station_topography_bathymetries');
        Schema::table('station_topography_bathymetries', function ($table) {
            $table->dropForeign('station_characteristics_topography_bathymetry_altitude_depth_fo');
            $table->dropForeign('station_characteristics_topography_bathymetry_created_by_foreig');
            $table->dropForeign('station_characteristics_topography_bathymetry_id_station_foreig');
            $table->dropForeign('station_characteristics_topography_bathymetry_local_topo_foreig');
            $table->dropForeign('station_characteristics_topography_bathymetry_rel_elevation_for');
            $table->dropForeign('station_characteristics_topography_bathymetry_topo_context_fore');
            $table->dropForeign('station_characteristics_topography_bathymetry_updated_by_foreig');
            $table->dropColumn(['id_station', 'created_by', 'updated_by']);
            $table->dropColumn('local_topo');
            $table->dropColumn('rel_elevation');
            $table->dropColumn('topo_context');
            $table->dropColumn('altitude_depth');
            $table->dropColumn('date_created');
            $table->dropColumn('last_updated');
        });
        Schema::table('station_topography_bathymetries', function ($table) {
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('local_topo_type_id')->nullable()->constrained('local_topo_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('rel_elevation_type_id')->nullable()->constrained('rel_elevation_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('altitude_type_id')->nullable()->constrained('altitude_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::table('stations', function ($table) {
            $table->string('station_code');
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
