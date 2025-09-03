<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::rename('geopos_method_types', 'geopositioning_methods');
        Schema::table('coordinates', function (Blueprint $table) {
            $table->dropForeign(['geopos_method_type_id']);
            $table->dropColumn('geopos_method_type_id');
        });
        Schema::table('coordinates', function (Blueprint $table) {
            $table->foreignId('geopositioning_method_id')->nullable()->constrained('geopositioning_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->date('to')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('station_topography_bathymetries', function (Blueprint $table) {
            $table->dropForeign('station_topography_bathymetries_station_id_foreign');
            $table->dropForeign('station_topography_bathymetries_local_topo_type_id_foreign');
            $table->dropForeign('station_topography_bathymetries_rel_elevation_type_id_foreign');
            $table->dropForeign('station_topography_bathymetries_altitude_type_id_foreign');
        });
        Schema::table('station_topography_bathymetries', function (Blueprint $table) {
            $table->dropColumn('station_id');
            $table->dropColumn('local_topo_type_id');
            $table->dropColumn('rel_elevation_type_id');
            $table->dropColumn('altitude_type_id');
        });
        Schema::rename('local_topo_types', 'local_topographies');
        Schema::rename('rel_elevation_types', 'relative_elevations');
        Schema::rename('altitude_types', 'altitude_depths');
        Schema::rename('topo_context_types', 'topographic_contexts');
        Schema::table('station_topography_bathymetries', function (Blueprint $table) {
            $table->unsignedBigInteger('station_id');
            $table->foreign('station_id')->references('id')->on('stations');
            $table->foreignId('local_topography_id')->nullable()->constrained('local_topographies')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('relative_elevation_id')->nullable()->constrained('relative_elevations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('altitude_depth_id')->nullable()->constrained('altitude_depths')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('topographic_context_id')->nullable()->constrained('topographic_contexts')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('station_populations', function ($table) {
            $table->comment('Stations Populations in KM in thousands');
        });

        Schema::table('station_platform_event_logbooks', function (Blueprint $table) {
            $table->dropForeign(['station_event_type_id']);
        });
        Schema::dropIfExists('station_event_types');
        Schema::create('platform_events', function (Blueprint $table) {
            $table->id();
            $table->string('text');
            $table->foreignId('parent_id')->nullable()->constrained('observing_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::table('station_platform_event_logbooks', function (Blueprint $table) {
            $table->foreignId('platform_event_id')->nullable()->constrained('platform_events')->onUpdate('cascade')->onDelete('cascade');
            $table->renameColumn('online_ref', 'online_reference');
        });

        Schema::rename('photo_direction_types', 'direction_of_views');
        Schema::rename('focal_length_types', 'angle_of_views');

        Schema::dropIfExists('station_observation_network_affiliation');
        Schema::dropIfExists('station_network_affiliate_histories');
        Schema::dropIfExists('station_network_affiliations');
        Schema::table('observations', function (Blueprint $table) {
            $table->dropForeign(['obs_param_id']);
            $table->dropForeign(['obs_method_id']);
            $table->dropForeign(['geometry_type_id']);
            $table->dropColumn('obs_param_id');
            $table->dropColumn('obs_method_id');
            $table->dropColumn('geometry_type_id');
            $table->dropColumn('from');
            $table->dropColumn('to');
        });
        Schema::rename('obs_params', 'observed_variables');
        Schema::rename('geometry_types', 'geometries');
        Schema::table('observations', function (Blueprint $table) {
            $table->foreignId('observed_variable_id')->nullable()->constrained('observed_variables')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('observing_method_id')->nullable()->constrained('observing_methods')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('geometry_id')->nullable()->constrained('geometries')->onUpdate('cascade')->onDelete('cascade');
            $table->date('observed_since')->nullable();
            $table->date('observing_until')->nullable();
        });
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_type_id')->constrained('program_types')->references('id')->on('program_types')->onUpdate('cascade')->onDelete('cascade');
            $table->string('program_specific_identifier')->nullable();
            $table->boolean('is_mk')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('program_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('declared_status_id')->nullable()->constrained('declared_statuses')->references('id')->on('declared_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('affiliation_status_id')->nullable()->constrained('affiliation_statuses')->references('id')->on('affiliation_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('assessed_status_id')->nullable()->constrained('operating_statuses')->references('id')->on('operating_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->date('from')->nullable();
            $table->date('to')->nullable();
            $table->timestamps();
        });
        Schema::create('program_histories', function (Blueprint $table) {
            $table->id();
            $table->date('from')->nullable()->change();
            $table->date('to')->nullable()->change();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('declared_status_id')->nullable()->constrained('declared_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('assessed_status_id')->nullable()->constrained('operating_statuses')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('station_observation_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('observation_id')->nullable()->constrained('observations')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained('programs')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->json('additional_information')->nullable();
        });

        Schema::table('bibliographies', function (Blueprint $table) {
            $table->dropColumn('id_station');
            $table->foreignId('station_id')->constrained('stations')->onUpdate('cascade')->onDelete('cascade');
            $table->text('bibtex')->nullable()->change();
            $table->string('author')->nullable()->change();
            $table->string('year')->nullable()->change();
        });

        Schema::table('stations', function (Blueprint $table) {
            $table->renameColumn('site_url', 'station_url');
        });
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
